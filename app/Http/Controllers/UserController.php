<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\UserPermission;

class UserController extends Controller
{
    protected function checkSuperAdmin(Request $request)
    {
        $header = $request->header('Authorization');
        if ($header && str_starts_with($header, 'Bearer ')) {
            $raw = substr($header, 7);
            $payload = json_decode(base64_decode($raw), true);
            if (is_array($payload)) {
                if (isset($payload['role']) && $payload['role'] === 'superadmin') {
                    return true;
                }
                if (isset($payload['id'])) {
                    $u = User::find($payload['id']);
                    if ($u && $u->role === 'superadmin') {
                        return true;
                    }
                }
            }
        }
        $user = auth()->user();
        if ($user && $user->role === 'superadmin') {
            return true;
        }
        return false;
    }

    public function index(Request $request)
    {
        if (!$this->checkSuperAdmin($request)) {
            return response()->json(['detail' => 'Hanya Superadmin yang memiliki akses ke menu ini.'], 403);
        }

        $users = User::with('permission')->orderBy('id', 'asc')->get();

        $formatted = $users->map(function ($u) {
            $data = $u->toArray();
            $data['password'] = $u->password;
            if ($u->permission) {
                $data = array_merge($data, $u->permission->toArray());
            }
            return $data;
        });

        return response()->json(['users' => $formatted]);
    }

    public function store(Request $request)
    {
        if (!$this->checkSuperAdmin($request)) {
            return response()->json(['detail' => 'Hanya Superadmin yang dapat membuat user.'], 403);
        }

        $request->validate([
            'username' => 'required|string|unique:users,username',
            'full_name' => 'required|string',
            'password' => 'required|string|min:4',
            'role' => 'nullable|string',
        ]);

        $user = User::create([
            'username' => trim($request->username),
            'name' => trim($request->full_name),
            'email' => trim($request->username) . '@catatandana.local',
            'password' => $request->password,
            'role' => $request->role ?? 'user',
            'is_active' => true,
        ]);

        UserPermission::create([
            'user_id' => $user->id,
            'can_access_pribadi' => $request->boolean('can_access_pribadi', true),
            'pribadi_profile_ids' => $request->pribadi_profile_ids ?? '*',
            'can_access_perusahaan' => $request->boolean('can_access_perusahaan', true),
            'company_ids' => $request->company_ids ?? '*',
            'can_access_pt_perbulan' => $request->boolean('can_access_pt_perbulan', true),
            'pt_perbulan_company_ids' => $request->pt_perbulan_company_ids ?? '*',
            'can_access_loans' => $request->boolean('can_access_loans', true),
            'can_access_saham' => $request->boolean('can_access_saham', true),
            'can_manage_master' => $request->boolean('can_manage_master', false),
            'can_manage_users' => $request->boolean('can_manage_users', false),
            'can_edit_transactions' => $request->boolean('can_edit_transactions', true),
            'can_delete_transactions' => $request->boolean('can_delete_transactions', false),
        ]);

        return response()->json([
            'message' => 'User berhasil dibuat',
            'user_id' => $user->id,
        ]);
    }

    public function updatePermissions(Request $request, $id)
    {
        if (!$this->checkSuperAdmin($request)) {
            return response()->json(['detail' => 'Hanya Superadmin yang dapat mengubah hak akses.'], 403);
        }

        $perm = UserPermission::firstOrNew(['user_id' => $id]);
        $perm->can_access_pribadi = $request->boolean('can_access_pribadi');
        $perm->pribadi_profile_ids = $request->pribadi_profile_ids ?? '*';
        $perm->can_access_perusahaan = $request->boolean('can_access_perusahaan');
        $perm->company_ids = $request->company_ids ?? '*';
        $perm->can_access_pt_perbulan = $request->boolean('can_access_pt_perbulan');
        $perm->pt_perbulan_company_ids = $request->pt_perbulan_company_ids ?? '*';
        $perm->can_access_loans = $request->boolean('can_access_loans');
        $perm->can_access_saham = $request->boolean('can_access_saham');
        $perm->can_manage_master = $request->boolean('can_manage_master');
        $perm->can_manage_users = $request->boolean('can_manage_users');
        $perm->can_edit_transactions = $request->boolean('can_edit_transactions');
        $perm->can_delete_transactions = $request->boolean('can_delete_transactions');
        $perm->save();

        return response()->json(['message' => 'Hak akses user berhasil diperbarui realtime tanpa reload kode!']);
    }

    public function update(Request $request, $id)
    {
        if (!$this->checkSuperAdmin($request)) {
            return response()->json(['detail' => 'Hanya Superadmin yang dapat mengubah data user.'], 403);
        }

        $request->validate([
            'username' => 'nullable|string|unique:users,username,' . $id,
        ]);

        $user = User::findOrFail($id);
        if ($request->has('full_name')) $user->name = trim($request->full_name);
        if ($request->has('name')) $user->name = trim($request->name);
        if ($request->has('username') && filled($request->username)) {
            $user->username = trim($request->username);
            $user->email = trim($request->username) . '@catatandana.local';
        }
        if ($request->has('role')) $user->role = $request->role;
        if ($request->has('is_active')) $user->is_active = $request->boolean('is_active');
        if ($request->filled('password')) $user->password = $request->password;
        $user->save();

        if ($request->hasAny(['can_access_pribadi', 'can_access_perusahaan', 'can_access_pt_perbulan', 'can_access_loans', 'can_access_saham', 'can_manage_master', 'can_manage_users', 'can_edit_transactions', 'can_delete_transactions'])) {
            $perm = UserPermission::firstOrNew(['user_id' => $id]);
            $perm->can_access_pribadi = $request->boolean('can_access_pribadi');
            $perm->pribadi_profile_ids = $request->pribadi_profile_ids ?? '*';
            $perm->can_access_perusahaan = $request->boolean('can_access_perusahaan');
            $perm->company_ids = $request->company_ids ?? '*';
            $perm->can_access_pt_perbulan = $request->boolean('can_access_pt_perbulan');
            $perm->pt_perbulan_company_ids = $request->pt_perbulan_company_ids ?? '*';
            $perm->can_access_loans = $request->boolean('can_access_loans');
            $perm->can_access_saham = $request->boolean('can_access_saham');
            $perm->can_manage_master = $request->boolean('can_manage_master');
            $perm->can_manage_users = $request->boolean('can_manage_users');
            $perm->can_edit_transactions = $request->boolean('can_edit_transactions');
            $perm->can_delete_transactions = $request->boolean('can_delete_transactions');
            $perm->save();
        }

        return response()->json(['message' => 'Data user dan hak akses berhasil diperbarui!']);
    }

    public function resetPassword(Request $request, $id)
    {
        if (!$this->checkSuperAdmin($request)) {
            return response()->json(['detail' => 'Hanya Superadmin yang dapat mereset password.'], 403);
        }

        $request->validate(['new_password' => 'required|string|min:4']);
        $user = User::findOrFail($id);
        $user->password = $request->new_password;
        $user->save();

        return response()->json(['message' => 'Password user berhasil diubah']);
    }

    public function destroy(Request $request, $id)
    {
        if (!$this->checkSuperAdmin($request)) {
            return response()->json(['detail' => 'Hanya Superadmin yang dapat menghapus user.'], 403);
        }

        $user = User::findOrFail($id);
        if ($user->id == auth()->id()) {
            return response()->json(['detail' => 'Anda tidak dapat menghapus akun Anda sendiri saat sedang aktif.'], 400);
        }

        $user->delete();

        return response()->json(['message' => 'User berhasil dihapus']);
    }
}
