<?php

namespace App\Http\Controllers;

use App\Models\PersonalProperty;
use App\Models\PersonalVehicle;
use App\Models\PersonalCvCapital;
use Illuminate\Http\Request;

class PersonalAssetController extends Controller
{
    // ==================== PROPERTIES (TANAH & BANGUNAN) ====================
    public function properties(Request $request)
    {
        $owner = $request->query('owner');
        $query = PersonalProperty::query();

        if ($owner) {
            $query->where('owner_name', 'like', "%{$owner}%");
        }

        $items = $query->orderBy('njopkp', 'desc')->get();

        $summary = [
            'total_njop' => (float) $items->sum('njopkp'),
            'total_land_area' => (float) $items->sum('land_area'),
            'total_building_area' => (float) $items->sum('building_area'),
            'count' => $items->count(),
        ];

        return response()->json([
            'status' => 'success',
            'data' => $items,
            'summary' => $summary,
        ]);
    }

    public function storeProperty(Request $request)
    {
        $validated = $request->validate([
            'profile_id' => 'nullable|exists:personal_profiles,id',
            'owner_name' => 'required|string',
            'property_name' => 'required|string',
            'nop' => 'nullable|string',
            'njopkp' => 'required|numeric|min:0',
            'land_area' => 'nullable|numeric|min:0',
            'building_area' => 'nullable|numeric|min:0',
            'acquisition_year' => 'nullable|integer',
            'acquisition_cost' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $item = PersonalProperty::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Harta properti berhasil ditambahkan.',
            'data' => $item,
        ], 201);
    }

    public function updateProperty(Request $request, $id)
    {
        $item = PersonalProperty::findOrFail($id);

        $validated = $request->validate([
            'profile_id' => 'nullable|exists:personal_profiles,id',
            'owner_name' => 'required|string',
            'property_name' => 'required|string',
            'nop' => 'nullable|string',
            'njopkp' => 'required|numeric|min:0',
            'land_area' => 'nullable|numeric|min:0',
            'building_area' => 'nullable|numeric|min:0',
            'acquisition_year' => 'nullable|integer',
            'acquisition_cost' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $item->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Harta properti berhasil diperbarui.',
            'data' => $item,
        ]);
    }

    public function deleteProperty($id)
    {
        $item = PersonalProperty::findOrFail($id);
        $item->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Harta properti berhasil dihapus.',
        ]);
    }

    // ==================== VEHICLES (KENDARAAN PRIBADI) ====================
    public function vehicles(Request $request)
    {
        $user = $request->query('user');
        $query = PersonalVehicle::query();

        if ($user) {
            $query->where('user_name', 'like', "%{$user}%")
                  ->orWhere('owner_name', 'like', "%{$user}%");
        }

        $items = $query->orderBy('plate_number')->get();

        $summary = [
            'total_vehicles' => $items->count(),
            'total_pkb' => (float) $items->sum('pkb_amount'),
        ];

        return response()->json([
            'status' => 'success',
            'data' => $items,
            'summary' => $summary,
        ]);
    }

    public function storeVehicle(Request $request)
    {
        $validated = $request->validate([
            'profile_id' => 'nullable|exists:personal_profiles,id',
            'user_name' => 'required|string',
            'owner_name' => 'required|string',
            'nik' => 'nullable|string',
            'plate_number' => 'required|string',
            'engine_number' => 'nullable|string',
            'valid_until' => 'nullable|date',
            'valid_until_text' => 'nullable|string',
            'acquisition_year' => 'nullable|integer',
            'acquisition_cost' => 'nullable|numeric|min:0',
            'pkb_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $item = PersonalVehicle::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Kendaraan pribadi berhasil ditambahkan.',
            'data' => $item,
        ], 201);
    }

    public function updateVehicle(Request $request, $id)
    {
        $item = PersonalVehicle::findOrFail($id);

        $validated = $request->validate([
            'profile_id' => 'nullable|exists:personal_profiles,id',
            'user_name' => 'required|string',
            'owner_name' => 'required|string',
            'nik' => 'nullable|string',
            'plate_number' => 'required|string',
            'engine_number' => 'nullable|string',
            'valid_until' => 'nullable|date',
            'valid_until_text' => 'nullable|string',
            'acquisition_year' => 'nullable|integer',
            'acquisition_cost' => 'nullable|numeric|min:0',
            'pkb_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $item->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Kendaraan pribadi berhasil diperbarui.',
            'data' => $item,
        ]);
    }

    public function deleteVehicle($id)
    {
        $item = PersonalVehicle::findOrFail($id);
        $item->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Kendaraan pribadi berhasil dihapus.',
        ]);
    }

    // ==================== CV CAPITALS & PRIVE ====================
    public function cvCapitals(Request $request)
    {
        $year = (int) $request->query('year', 2025);
        $query = PersonalCvCapital::where('year', $year);

        $items = $query->orderBy('cv_name')->orderBy('ownership_percentage', 'desc')->get();
        $grouped = $items->groupBy('cv_name');

        $summary = [
            'year' => $year,
            'total_opening' => (float) $items->sum('opening_capital'),
            'total_addition' => (float) $items->sum('capital_addition'),
            'total_income' => (float) $items->sum('income_share'),
            'total_return' => (float) $items->sum('capital_return'),
            'total_prive' => (float) $items->sum('prive'),
            'total_closing' => (float) $items->sum('closing_capital'),
        ];

        return response()->json([
            'status' => 'success',
            'year' => $year,
            'data' => $items,
            'grouped' => $grouped,
            'summary' => $summary,
        ]);
    }

    public function storeCvCapital(Request $request)
    {
        $validated = $request->validate([
            'year' => 'required|integer',
            'cv_name' => 'required|string',
            'owner_name' => 'required|string',
            'ownership_percentage' => 'required|numeric',
            'opening_capital' => 'nullable|numeric|min:0',
            'capital_addition' => 'nullable|numeric|min:0',
            'income_share' => 'nullable|numeric|min:0',
            'capital_return' => 'nullable|numeric|min:0',
            'prive' => 'nullable|numeric|min:0',
            'closing_capital' => 'nullable|numeric|min:0',
        ]);

        $item = PersonalCvCapital::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Catatan modal & prive CV berhasil disimpan.',
            'data' => $item,
        ], 201);
    }
}
