<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BankAccount;
use App\Models\Transaction;
use App\Models\Company;
use App\Models\Currency;

class ReportController extends Controller
{
    public function rekeningKoran(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // CASE 1: Single Bank Account
        if ($request->filled('bank_account_id')) {
            $bank = BankAccount::with(['profile', 'company'])->findOrFail($request->bank_account_id);
            $initialBalance = (float)$bank->initial_balance;

            // Prior mutations before start_date (in account currency)
            $priorKredit = 0.0;
            $priorDebet = 0.0;

            if ($startDate) {
                $priorTxs = Transaction::where('bank_account_id', $bank->id)
                    ->where('trans_date', '<', $startDate)
                    ->get();
                foreach ($priorTxs as $t) {
                    if ($t->mutation_type === 'kredit') {
                        $priorKredit += (float)$t->nominal;
                    } else {
                        $priorDebet += (float)$t->nominal;
                    }
                }
            }

            $startingBalance = $initialBalance + ($priorKredit - $priorDebet);

            // Period transactions
            $query = Transaction::where('bank_account_id', $bank->id);
            if ($startDate) $query->where('trans_date', '>=', $startDate);
            if ($endDate) $query->where('trans_date', '<=', $endDate);

            $txs = $query->orderBy('trans_date', 'asc')->orderBy('id', 'asc')->get();

            $running = $startingBalance;
            $totalDebet = 0.0;
            $totalKredit = 0.0;

            $enhanced = [];
            foreach ($txs as $t) {
                $nom = (float)$t->nominal;
                $isKredit = $t->mutation_type === 'kredit';
                if ($isKredit) {
                    $running += $nom;
                    $totalKredit += $nom;
                    $debetCol = 0.0;
                    $kreditCol = $nom;
                } else {
                    $running -= $nom;
                    $totalDebet += $nom;
                    $debetCol = $nom;
                    $kreditCol = 0.0;
                }

                $item = $t->toArray();
                $item['debet'] = $debetCol;
                $item['kredit'] = $kreditCol;
                $item['running_balance'] = round($running, 2);
                $enhanced[] = $item;
            }

            $endingBalance = $running;
            $averageBalance = count($enhanced) > 0 ? ($startingBalance + $endingBalance) / 2.0 : $startingBalance;

            return response()->json([
                'bank_account' => $bank,
                'is_combined' => false,
                'period' => ['start_date' => $startDate, 'end_date' => $endDate],
                'summary' => [
                    'saldo_awal' => round($startingBalance, 2),
                    'total_debet' => round($totalDebet, 2),
                    'total_kredit' => round($totalKredit, 2),
                    'saldo_akhir' => round($endingBalance, 2),
                    'saldo_rata_rata' => round($averageBalance, 2),
                ],
                'transactions' => $enhanced,
            ]);
        }

        // CASE 2: Combined / ALL Bank Accounts (Gabungan)
        $rates = Currency::pluck('default_rate', 'code')->toArray();
        $rates['IDR'] = 1.0;
        if (!isset($rates['USD']) || $rates['USD'] <= 0) $rates['USD'] = 15850.0;
        if (!isset($rates['SGD']) || $rates['SGD'] <= 0) $rates['SGD'] = 11800.0;

        $entityType = $request->input('entity_type', 'pribadi');
        $bankQuery = BankAccount::where('entity_type', $entityType);
        if ($entityType === 'pribadi') {
            if ($request->filled('profile_id')) {
                $bankQuery->where('profile_id', $request->profile_id);
            } else {
                $firstProf = \App\Models\PersonalProfile::first();
                if ($firstProf) {
                    $bankQuery->where('profile_id', $firstProf->id);
                }
            }
        } elseif ($entityType === 'perusahaan') {
            if ($request->filled('company_id')) {
                $bankQuery->where('company_id', $request->company_id);
            }
        }
        $banks = $bankQuery->get();
        $bankIds = $banks->pluck('id')->toArray();

        // Combined initial balance across all accounts in IDR
        $initialBalance = 0.0;
        foreach ($banks as $b) {
            $rate = $rates[$b->currency] ?? 1.0;
            $initialBalance += (float)$b->initial_balance * $rate;
        }

        // Prior mutations before start_date in IDR
        $priorKredit = 0.0;
        $priorDebet = 0.0;

        if ($startDate) {
            $priorTxs = Transaction::whereIn('bank_account_id', $bankIds)
                ->where('trans_date', '<', $startDate)
                ->get();
            foreach ($priorTxs as $t) {
                if ($t->mutation_type === 'kredit') {
                    $priorKredit += (float)$t->total_idr;
                } else {
                    $priorDebet += (float)$t->total_idr;
                }
            }
        }

        $startingBalance = $initialBalance + ($priorKredit - $priorDebet);

        // Period transactions in IDR
        $query = Transaction::whereIn('bank_account_id', $bankIds);
        if ($startDate) $query->where('trans_date', '>=', $startDate);
        if ($endDate) $query->where('trans_date', '<=', $endDate);

        $txs = $query->orderBy('trans_date', 'asc')->orderBy('id', 'asc')->get();

        $running = $startingBalance;
        $totalDebet = 0.0;
        $totalKredit = 0.0;

        $enhanced = [];
        foreach ($txs as $t) {
            $nom = (float)$t->total_idr;
            $isKredit = $t->mutation_type === 'kredit';
            if ($isKredit) {
                $running += $nom;
                $totalKredit += $nom;
                $debetCol = 0.0;
                $kreditCol = $nom;
            } else {
                $running -= $nom;
                $totalDebet += $nom;
                $debetCol = $nom;
                $kreditCol = 0.0;
            }

            $item = $t->toArray();
            $item['debet'] = $debetCol;
            $item['kredit'] = $kreditCol;
            $item['running_balance'] = round($running, 2);
            $enhanced[] = $item;
        }

        $endingBalance = $running;
        $averageBalance = count($enhanced) > 0 ? ($startingBalance + $endingBalance) / 2.0 : $startingBalance;

        return response()->json([
            'bank_account' => null,
            'is_combined' => true,
            'currency' => 'IDR',
            'period' => ['start_date' => $startDate, 'end_date' => $endDate],
            'summary' => [
                'saldo_awal' => round($startingBalance, 2),
                'total_debet' => round($totalDebet, 2),
                'total_kredit' => round($totalKredit, 2),
                'saldo_akhir' => round($endingBalance, 2),
                'saldo_rata_rata' => round($averageBalance, 2),
            ],
            'transactions' => $enhanced,
        ]);
    }

    public function neraca(Request $request)
    {
        $entityType = $request->input('entity_type', 'pribadi');
        $asOfDate = $request->input('as_of_date', date('Y-m-d'));

        // Rates map
        $rates = Currency::pluck('default_rate', 'code')->toArray();
        $rates['IDR'] = 1.0;

        $bankQuery = BankAccount::with(['company', 'profile'])
            ->where('entity_type', $entityType);

        $subsidiaries = [];
        $includeSubsidiaries = filter_var($request->input('include_subsidiaries', true), FILTER_VALIDATE_BOOLEAN);

        if ($entityType === 'pribadi') {
            if ($request->filled('profile_id')) {
                $bankQuery->where('profile_id', $request->profile_id);
            }
        } elseif ($entityType === 'perusahaan') {
            if ($request->filled('company_id')) {
                $companyId = (int)$request->company_id;
                if ($includeSubsidiaries) {
                    $comps = Company::where('id', $companyId)->orWhere('parent_id', $companyId)->get();
                    $compIds = $comps->pluck('id')->toArray();
                    $subsidiaries = $comps->where('id', '!=', $companyId)->values()->toArray();
                    $bankQuery->whereIn('company_id', $compIds);
                } else {
                    $bankQuery->where('company_id', $companyId);
                }
            }
        }

        $banks = $bankQuery->orderBy('account_category', 'asc')->orderBy('bank_name', 'asc')->get();

        $totalAktivaIdr = 0.0;
        $totalKewajibanIdr = 0.0;

        $classified = [
            'tabungan' => [],
            'deposito' => [],
            'investasi' => [],
            'kartu_kredit' => [],
            'lainnya' => [],
        ];

        $companyBreakdown = [];

        foreach ($banks as $b) {
            $init = (float)$b->initial_balance;
            $curr = $b->currency;
            $rate = $rates[$curr] ?? 1.0;

            // Mutasi up to asOfDate
            $txs = Transaction::where('bank_account_id', $b->id)
                ->where('trans_date', '<=', $asOfDate)
                ->get();

            $kredit = 0.0;
            $debet = 0.0;
            foreach ($txs as $t) {
                if ($t->mutation_type === 'kredit') {
                    $kredit += (float)$t->nominal;
                } else {
                    $debet += (float)$t->nominal;
                }
            }

            $currentBalOrig = $init + ($kredit - $debet);
            $balanceIdr = $currentBalOrig * $rate;

            $item = [
                'bank_account_id' => $b->id,
                'bank_name' => $b->bank_name,
                'account_number' => $b->account_number,
                'account_name' => $b->account_name,
                'category' => $b->account_category,
                'currency' => $curr,
                'initial_balance' => $init,
                'current_balance_original' => round($currentBalOrig, 2),
                'exchange_rate' => $rate,
                'current_balance_idr' => round($balanceIdr, 2),
                'company_name' => $b->company ? $b->company->name : null,
                'company_id' => $b->company_id,
                'profile_name' => $b->profile ? $b->profile->name : null,
            ];

            $cat = $b->account_category;
            if (isset($classified[$cat])) {
                $classified[$cat][] = $item;
            } else {
                $classified['lainnya'][] = $item;
            }

            if ($cat === 'kartu_kredit' || $balanceIdr < 0) {
                $totalKewajibanIdr += abs($balanceIdr);
            } else {
                $totalAktivaIdr += $balanceIdr;
            }

            $cName = $b->company ? $b->company->name : 'Independen';
            if (!isset($companyBreakdown[$cName])) {
                $companyBreakdown[$cName] = ['total_aktiva' => 0.0, 'total_kewajiban' => 0.0, 'accounts' => []];
            }
            $companyBreakdown[$cName]['accounts'][] = $item;
            if ($cat === 'kartu_kredit' || $balanceIdr < 0) {
                $companyBreakdown[$cName]['total_kewajiban'] += abs($balanceIdr);
            } else {
                $companyBreakdown[$cName]['total_aktiva'] += $balanceIdr;
            }
        }

        $netWorthIdr = $totalAktivaIdr - $totalKewajibanIdr;

        return response()->json([
            'as_of_date' => $asOfDate,
            'entity_type' => $entityType,
            'is_consolidated' => $includeSubsidiaries && count($subsidiaries) > 0,
            'subsidiaries_count' => count($subsidiaries),
            'total_aktiva_idr' => round($totalAktivaIdr, 2),
            'total_kewajiban_idr' => round($totalKewajibanIdr, 2),
            'net_worth_idr' => round($netWorthIdr, 2),
            'classified_accounts' => $classified,
            'company_breakdown' => $companyBreakdown,
        ]);
    }

    public function rekapPihak(Request $request)
    {
        $entityType = $request->input('entity_type', 'pribadi');
        $query = Transaction::where('entity_type', $entityType);

        if ($entityType === 'pribadi' && $request->filled('profile_id')) {
            $query->where('profile_id', $request->profile_id);
        } elseif ($entityType === 'perusahaan' && $request->filled('company_id')) {
            $query->where('company_id', $request->company_id);
        }

        if ($request->filled('year')) {
            $query->whereYear('trans_date', $request->year);
        }
        if ($request->filled('month')) {
            $query->whereMonth('trans_date', $request->month);
        }

        // To Parties (Untuk Siapa)
        $toParties = (clone $query)->whereNotNull('to_party_name')
            ->where('to_party_name', '!=', '')
            ->selectRaw('to_party_name, category_name, mutation_type, COUNT(*) as count, SUM(total_idr) as total_idr')
            ->groupBy('to_party_name', 'category_name', 'mutation_type')
            ->orderByDesc('total_idr')
            ->get();

        // From Parties (Dari Siapa)
        $fromParties = (clone $query)->whereNotNull('from_party_name')
            ->where('from_party_name', '!=', '')
            ->selectRaw('from_party_name, category_name, mutation_type, COUNT(*) as count, SUM(total_idr) as total_idr')
            ->groupBy('from_party_name', 'category_name', 'mutation_type')
            ->orderByDesc('total_idr')
            ->get();

        // Categories breakdown
        $categories = (clone $query)->whereNotNull('category_name')
            ->selectRaw('category_name, mutation_type, COUNT(*) as count, SUM(total_idr) as total_idr')
            ->groupBy('category_name', 'mutation_type')
            ->orderByDesc('total_idr')
            ->get();

        return response()->json([
            'to_parties' => $toParties,
            'from_parties' => $fromParties,
            'categories' => $categories,
        ]);
    }
}
