<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Currency;
use App\Models\Party;
use App\Models\Category;
use App\Models\PersonalProfile;
use App\Models\Company;
use App\Models\BankAccount;

class MasterController extends Controller
{
    public function all()
    {
        $currencies = Currency::orderBy('code', 'asc')->get();
        $parties = Party::orderBy('name', 'asc')->get();
        $categories = Category::orderBy('name', 'asc')->get();
        $profiles = PersonalProfile::orderBy('name', 'asc')->get();
        $companies = Company::orderByRaw('parent_id IS NOT NULL, name asc')->get();
        
        $banks = BankAccount::with(['profile', 'company'])
            ->orderBy('bank_name', 'asc')
            ->get()
            ->map(function ($b) {
                return [
                    'id' => $b->id,
                    'entity_type' => $b->entity_type,
                    'profile_id' => $b->profile_id,
                    'company_id' => $b->company_id,
                    'profile_name' => $b->profile ? $b->profile->name : null,
                    'company_name' => $b->company ? $b->company->name : null,
                    'bank_name' => $b->bank_name,
                    'account_number' => $b->account_number,
                    'account_name' => $b->account_name,
                    'account_category' => $b->account_category,
                    'currency' => $b->currency,
                    'initial_balance' => (float)$b->initial_balance,
                    'notes' => $b->notes,
                ];
            });

        return response()->json([
            'currencies' => $currencies,
            'parties' => $parties,
            'categories' => $categories,
            'profiles' => $profiles,
            'companies' => $companies,
            'banks' => $banks,
        ]);
    }

    public function storeBank(Request $request)
    {
        $request->validate([
            'entity_type' => 'required|in:pribadi,perusahaan',
            'bank_name' => 'required|string',
            'account_number' => 'required|string',
            'account_name' => 'required|string',
            'account_category' => 'required|string',
            'currency' => 'required|string',
            'initial_balance' => 'numeric',
        ]);

        $bank = BankAccount::create([
            'entity_type' => $request->entity_type,
            'profile_id' => $request->entity_type === 'pribadi' ? $request->profile_id : null,
            'company_id' => $request->entity_type === 'perusahaan' ? $request->company_id : null,
            'bank_name' => trim($request->bank_name),
            'account_number' => trim($request->account_number),
            'account_name' => trim($request->account_name),
            'account_category' => $request->account_category,
            'currency' => strtoupper(trim($request->currency)),
            'initial_balance' => (float)($request->initial_balance ?? 0),
            'notes' => $request->notes,
        ]);

        return response()->json(['message' => 'Akun bank berhasil didaftarkan', 'id' => $bank->id]);
    }

    public function updateBank(Request $request, $id)
    {
        $bank = BankAccount::findOrFail($id);

        $request->validate([
            'entity_type' => 'required|in:pribadi,perusahaan',
            'bank_name' => 'required|string',
            'account_number' => 'required|string',
            'account_name' => 'required|string',
            'account_category' => 'required|string',
            'currency' => 'required|string',
            'initial_balance' => 'numeric',
        ]);

        $bank->update([
            'entity_type' => $request->entity_type,
            'profile_id' => $request->entity_type === 'pribadi' ? $request->profile_id : null,
            'company_id' => $request->entity_type === 'perusahaan' ? $request->company_id : null,
            'bank_name' => trim($request->bank_name),
            'account_number' => trim($request->account_number),
            'account_name' => trim($request->account_name),
            'account_category' => $request->account_category,
            'currency' => strtoupper(trim($request->currency)),
            'initial_balance' => (float)($request->initial_balance ?? 0),
            'notes' => $request->notes,
        ]);

        return response()->json(['message' => 'Akun bank dan saldo awal berhasil diperbarui', 'data' => $bank]);
    }

    public function destroyBank($id)
    {
        $bank = BankAccount::findOrFail($id);
        $bank->delete();
        return response()->json(['message' => 'Akun bank berhasil dihapus']);
    }

    public function storeParty(Request $request)
    {
        $request->validate(['name' => 'required|string|unique:parties,name']);
        $party = Party::create([
            'name' => trim($request->name),
            'role_type' => $request->role_type ?? 'both',
            'notes' => $request->notes,
        ]);
        return response()->json(['message' => 'Pihak relasi berhasil ditambahkan', 'id' => $party->id]);
    }

    public function storeCategory(Request $request)
    {
        $request->validate(['name' => 'required|string|unique:categories,name']);
        $category = Category::create([
            'name' => trim($request->name),
            'type' => $request->type ?? 'all',
            'color' => $request->color ?? '#3b82f6',
        ]);
        return response()->json(['message' => 'Kategori berhasil ditambahkan', 'id' => $category->id]);
    }

    public function updateCategory(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        $request->validate(['name' => 'required|string|unique:categories,name,' . $id]);
        $category->update([
            'name' => trim($request->name),
            'type' => $request->type ?? 'all',
            'color' => $request->color ?? '#3b82f6',
        ]);
        return response()->json(['message' => 'Kategori berhasil diperbarui']);
    }

    public function destroyCategory($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();
        return response()->json(['message' => 'Kategori berhasil dihapus']);
    }

    public function storeCurrency(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:5',
            'name' => 'required|string',
            'symbol' => 'required|string',
            'default_rate' => 'required|numeric',
        ]);

        Currency::updateOrCreate(
            ['code' => strtoupper(trim($request->code))],
            [
                'name' => trim($request->name),
                'symbol' => trim($request->symbol),
                'default_rate' => (float)$request->default_rate,
            ]
        );

        return response()->json(['message' => 'Mata uang berhasil disimpan']);
    }

    public function updateCurrency(Request $request, $code)
    {
        $currency = Currency::where('code', strtoupper($code))->firstOrFail();
        $request->validate([
            'name' => 'required|string',
            'symbol' => 'required|string',
            'default_rate' => 'required|numeric',
        ]);

        $currency->update([
            'name' => trim($request->name),
            'symbol' => trim($request->symbol),
            'default_rate' => (float)$request->default_rate,
        ]);

        return response()->json(['message' => 'Mata uang berhasil diperbarui']);
    }

    public function destroyCurrency($code)
    {
        $currency = Currency::where('code', strtoupper($code))->firstOrFail();
        if (strtoupper($currency->code) === 'IDR') {
            return response()->json(['detail' => 'Mata uang IDR adalah mata uang dasar dan tidak dapat dihapus.'], 400);
        }
        $currency->delete();
        return response()->json(['message' => 'Mata uang berhasil dihapus']);
    }

    public function storeCompany(Request $request)
    {
        $request->validate(['name' => 'required|string']);
        $company = Company::create([
            'name' => trim($request->name),
            'code' => $request->code,
            'parent_id' => $request->parent_id ?: null,
            'npwp' => $request->npwp,
            'address' => $request->address,
            'notes' => $request->notes,
        ]);
        return response()->json(['message' => 'Perusahaan berhasil ditambahkan', 'id' => $company->id]);
    }

    public function updateCompany(Request $request, $id)
    {
        $company = Company::findOrFail($id);
        $request->validate(['name' => 'required|string']);
        $company->update([
            'name' => trim($request->name),
            'code' => $request->code,
            'parent_id' => $request->parent_id ?: null,
            'npwp' => $request->npwp,
            'address' => $request->address,
            'notes' => $request->notes,
        ]);
        return response()->json(['message' => 'Perusahaan berhasil diperbarui']);
    }

    public function destroyCompany($id)
    {
        $company = Company::findOrFail($id);
        $company->delete();
        return response()->json(['message' => 'Perusahaan berhasil dihapus']);
    }

    public function storeProfile(Request $request)
    {
        $request->validate(['name' => 'required|string']);
        $profile = PersonalProfile::create([
            'name' => trim($request->name),
            'nik' => $request->nik,
            'phone' => $request->phone,
            'notes' => $request->notes,
        ]);
        return response()->json(['message' => 'Profil pribadi berhasil ditambahkan', 'id' => $profile->id]);
    }
}
