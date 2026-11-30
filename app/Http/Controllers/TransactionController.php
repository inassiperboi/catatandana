<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Company;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $entityType = $request->input('entity_type', 'pribadi');
        $query = Transaction::with(['bankAccount', 'profile', 'company'])
            ->where('entity_type', $entityType);

        if ($entityType === 'pribadi') {
            if ($request->filled('profile_id')) {
                $query->where('profile_id', $request->profile_id);
            }
        } elseif ($entityType === 'perusahaan') {
            if ($request->filled('company_id')) {
                $companyId = (int)$request->company_id;
                $includeSubsidiaries = filter_var($request->input('include_subsidiaries', false), FILTER_VALIDATE_BOOLEAN);

                if ($includeSubsidiaries) {
                    $companyIds = Company::where('id', $companyId)
                        ->orWhere('parent_id', $companyId)
                        ->pluck('id')
                        ->toArray();
                    $query->whereIn('company_id', $companyIds);
                } else {
                    $query->where('company_id', $companyId);
                }
            }
        }

        if ($request->filled('bank_account_id')) {
            $query->where('bank_account_id', $request->bank_account_id);
        }

        if ($request->filled('start_date')) {
            $query->where('trans_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->where('trans_date', '<=', $request->end_date);
        }

        if ($request->filled('category_name')) {
            $query->where('category_name', $request->category_name);
        }

        if ($request->filled('party_name')) {
            $p = '%' . $request->party_name . '%';
            $query->where(function ($q) use ($p) {
                $q->where('from_party_name', 'like', $p)
                  ->orWhere('to_party_name', 'like', $p);
            });
        }

        if ($request->filled('search')) {
            $s = '%' . $request->search . '%';
            $query->where(function ($q) use ($s) {
                $q->where('description', 'like', $s)
                  ->orWhere('notes', 'like', $s)
                  ->orWhere('from_party_name', 'like', $s)
                  ->orWhere('to_party_name', 'like', $s);
            });
        }

        $transactions = $query->orderBy('trans_date', 'asc')
            ->orderBy('id', 'asc')
            ->get()
            ->map(function ($t) {
                return [
                    'id' => $t->id,
                    'entity_type' => $t->entity_type,
                    'profile_id' => $t->profile_id,
                    'company_id' => $t->company_id,
                    'bank_account_id' => $t->bank_account_id,
                    'bank_name' => $t->bankAccount ? $t->bankAccount->bank_name : null,
                    'account_number' => $t->bankAccount ? $t->bankAccount->account_number : null,
                    'account_name' => $t->bankAccount ? $t->bankAccount->account_name : null,
                    'company_name' => $t->company ? $t->company->name : null,
                    'profile_name' => $t->profile ? $t->profile->name : null,
                    'date_type' => $t->date_type,
                    'trans_date' => $t->trans_date ? $t->trans_date->format('Y-m-d') : null,
                    'trans_date_end' => $t->trans_date_end ? $t->trans_date_end->format('Y-m-d') : null,
                    'date_display' => $t->date_display ?: ($t->trans_date ? $t->trans_date->format('Y-m-d') : ''),
                    'description' => $t->description,
                    'currency' => $t->currency,
                    'nominal' => (float)$t->nominal,
                    'exchange_rate' => (float)$t->exchange_rate,
                    'total_idr' => (float)$t->total_idr,
                    'mutation_type' => $t->mutation_type,
                    'from_party_name' => $t->from_party_name,
                    'to_party_name' => $t->to_party_name,
                    'category_name' => $t->category_name,
                    'notes' => $t->notes,
                ];
            });

        return response()->json([
            'transactions' => $transactions,
            'count' => $transactions->count(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'entity_type' => 'required|in:pribadi,perusahaan',
            'bank_account_id' => 'required|exists:bank_accounts,id',
            'trans_date' => 'required|date',
            'description' => 'required|string',
            'currency' => 'required|string',
            'nominal' => 'required|numeric',
            'exchange_rate' => 'required|numeric',
            'mutation_type' => 'required|in:debet,kredit',
        ]);

        $nominal = (float)$request->nominal;
        $rate = (float)($request->exchange_rate > 0 ? $request->exchange_rate : 1.0);
        $totalIdr = round($nominal * $rate, 2);

        $dateDisplay = $request->date_display;
        if (!$dateDisplay) {
            if ($request->date_type === 'range' && $request->trans_date_end) {
                $dateDisplay = $request->trans_date . ' s/d ' . $request->trans_date_end;
            } else {
                $dateDisplay = $request->trans_date;
            }
        }

        $userId = auth()->id() ?? 1;

        $tx = Transaction::create([
            'entity_type' => $request->entity_type,
            'profile_id' => $request->entity_type === 'pribadi' ? $request->profile_id : null,
            'company_id' => $request->entity_type === 'perusahaan' ? $request->company_id : null,
            'bank_account_id' => $request->bank_account_id,
            'date_type' => $request->date_type ?? 'single',
            'trans_date' => $request->trans_date,
            'trans_date_end' => $request->date_type === 'range' ? $request->trans_date_end : null,
            'date_display' => $dateDisplay,
            'description' => trim($request->description),
            'currency' => strtoupper(trim($request->currency)),
            'nominal' => $nominal,
            'exchange_rate' => $rate,
            'total_idr' => $totalIdr,
            'mutation_type' => strtolower($request->mutation_type),
            'from_party_name' => $request->from_party_name ? trim($request->from_party_name) : null,
            'to_party_name' => $request->to_party_name ? trim($request->to_party_name) : null,
            'category_name' => $request->category_name,
            'notes' => $request->notes,
            'created_by' => $userId,
        ]);

        return response()->json(['message' => 'Transaksi berhasil disimpan', 'id' => $tx->id]);
    }

    public function update(Request $request, $id)
    {
        $tx = Transaction::findOrFail($id);

        if ($request->has('description')) $tx->description = trim($request->description);
        if ($request->has('trans_date')) $tx->trans_date = $request->trans_date;
        if ($request->has('trans_date_end')) $tx->trans_date_end = $request->trans_date_end;
        if ($request->has('date_display')) $tx->date_display = $request->date_display;
        if ($request->has('currency')) $tx->currency = strtoupper(trim($request->currency));
        if ($request->has('nominal')) $tx->nominal = (float)$request->nominal;
        if ($request->has('exchange_rate')) $tx->exchange_rate = (float)$request->exchange_rate;
        if ($request->has('mutation_type')) $tx->mutation_type = strtolower($request->mutation_type);
        if ($request->has('from_party_name')) $tx->from_party_name = trim($request->from_party_name);
        if ($request->has('to_party_name')) $tx->to_party_name = trim($request->to_party_name);
        if ($request->has('category_name')) $tx->category_name = $request->category_name;
        if ($request->has('notes')) $tx->notes = $request->notes;

        $tx->total_idr = round($tx->nominal * $tx->exchange_rate, 2);
        $tx->save();

        return response()->json(['message' => 'Keterangan dan transaksi berhasil diperbarui']);
    }

    public function destroy($id)
    {
        $tx = Transaction::findOrFail($id);
        $tx->delete();
        return response()->json(['message' => 'Transaksi berhasil dihapus']);
    }
}
