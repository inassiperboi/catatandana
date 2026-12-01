<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use App\Models\UserPermission;

class UserController extends Controller
{
    /**
     * Pastikan kolom hak akses menu dinamis tersedia di tabel user_permissions
     * (self-healing jika server production belum menjalankan php artisan migrate).
     */
    protected function ensurePermissionColumnsExist(): void
    {
        if (!Schema::hasColumn('user_permissions', 'can_access_loans')) {
            Schema::table('user_permissions', function (Blueprint $table) {
                $table->boolean('can_access_loans')->default(true);
            });
        }
        if (!Schema::hasColumn('user_permissions', 'can_access_saham')) {
            Schema::table('user_permissions', function (Blueprint $table) {
                $table->boolean('can_access_saham')->default(true);
            });
        }
        if (!Schema::hasColumn('user_permissions', 'can_manage_users')) {
            Schema::table('user_permissions', function (Blueprint $table) {
                $table->boolean('can_manage_users')->default(false);
            });
        }
    }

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
                    $u = User::with('permission')->find($payload['id']);
                    if ($u && ($u->role === 'superadmin' || ($u->permission && $u->permission->can_manage_users))) {
                        return true;
                    }
                }
            }
        }
        $user = auth()->user();
        if ($user) {
            if ($user->role === 'superadmin') {
                return true;
            }
            $user->loadMissing('permission');
            if ($user->permission && $user->permission->can_manage_users) {
                return true;
            }
        }
        return false;
    }

    protected function saveUserPermissions(int $userId, Request $request, bool $isCreate = false): void
    {
        $this->ensurePermissionColumnsExist();
        $perm = UserPermission::firstOrNew(['user_id' => $userId]);
        $perm->can_access_pribadi = $isCreate ? $request->boolean('can_access_pribadi', true) : $request->boolean('can_access_pribadi');
        $perm->pribadi_profile_ids = $request->pribadi_profile_ids ?? '*';
        $perm->can_access_perusahaan = $isCreate ? $request->boolean('can_access_perusahaan', true) : $request->boolean('can_access_perusahaan');
        $perm->company_ids = $request->company_ids ?? '*';
        $perm->can_access_pt_perbulan = $isCreate ? $request->boolean('can_access_pt_perbulan', true) : $request->boolean('can_access_pt_perbulan');
        $perm->pt_perbulan_company_ids = $request->pt_perbulan_company_ids ?? '*';
        $perm->can_access_loans = $isCreate ? $request->boolean('can_access_loans', true) : $request->boolean('can_access_loans');
        $perm->can_access_saham = $isCreate ? $request->boolean('can_access_saham', true) : $request->boolean('can_access_saham');
        $perm->can_manage_master = $isCreate ? $request->boolean('can_manage_master', false) : $request->boolean('can_manage_master');
        $perm->can_manage_users = $isCreate ? $request->boolean('can_manage_users', false) : $request->boolean('can_manage_users');
        $perm->can_edit_transactions = $isCreate ? $request->boolean('can_edit_transactions', true) : $request->boolean('can_edit_transactions');
        $perm->can_delete_transactions = $isCreate ? $request->boolean('can_delete_transactions', false) : $request->boolean('can_delete_transactions');
        $perm->save();
    }

    public function index(Request $request)
    {
        if (!$this->checkSuperAdmin($request)) {
            return response()->json(['detail' => 'Hanya Superadmin yang memiliki akses ke menu ini.'], 403);
        }

        $this->ensurePermissionColumnsExist();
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

        try {
            $request->validate([
                'username' => 'required|string|unique:users,username',
                'full_name' => 'required|string',
                'password' => 'required|string|min:4',
                'role' => 'nullable|string',
            ]);

            $username = trim($request->username);
            $candidateEmail = $username . '@catatandana.local';
            if (User::where('email', $candidateEmail)->exists()) {
                $candidateEmail = $username . '_' . time() . '@catatandana.local';
            }

            $user = User::create([
                'username' => $username,
                'name' => trim($request->full_name),
                'email' => $candidateEmail,
                'password' => $request->password,
                'role' => $request->role ?? 'user',
                'is_active' => true,
            ]);

            $this->saveUserPermissions($user->id, $request, true);

            return response()->json([
                'message' => 'User berhasil dibuat',
                'user_id' => $user->id,
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'detail' => collect($e->errors())->flatten()->first() ?: 'Validasi gagal',
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'detail' => 'Gagal membuat user: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function updatePermissions(Request $request, $id)
    {
        if (!$this->checkSuperAdmin($request)) {
            return response()->json(['detail' => 'Hanya Superadmin yang dapat mengubah hak akses.'], 403);
        }

        try {
            $this->saveUserPermissions((int) $id, $request, false);
            return response()->json(['message' => 'Hak akses user berhasil diperbarui realtime tanpa reload kode!']);
        } catch (\Throwable $e) {
            return response()->json([
                'detail' => 'Gagal memperbarui hak akses: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        if (!$this->checkSuperAdmin($request)) {
            return response()->json(['detail' => 'Hanya Superadmin yang dapat mengubah data user.'], 403);
        }

        try {
            $request->validate([
                'username' => 'nullable|string|unique:users,username,' . $id,
            ]);

            $user = User::findOrFail($id);
            if ($request->has('full_name')) $user->name = trim($request->full_name);
            if ($request->has('name')) $user->name = trim($request->name);
            if ($request->has('username') && filled($request->username)) {
                $newUsername = trim($request->username);
                if ($user->username !== $newUsername) {
                    $user->username = $newUsername;
                    $candidateEmail = $newUsername . '@catatandana.local';
                    if (!User::where('email', $candidateEmail)->where('id', '!=', $user->id)->exists()) {
                        $user->email = $candidateEmail;
                    }
                }
            }
            if ($request->has('role')) $user->role = $request->role;
            if ($request->has('is_active')) $user->is_active = $request->boolean('is_active');
            if ($request->filled('password')) $user->password = $request->password;
            $user->save();

            if ($request->hasAny(['can_access_pribadi', 'can_access_perusahaan', 'can_access_pt_perbulan', 'can_access_loans', 'can_access_saham', 'can_manage_master', 'can_manage_users', 'can_edit_transactions', 'can_delete_transactions'])) {
                $this->saveUserPermissions((int) $id, $request, false);
            }

            return response()->json(['message' => 'Data user dan hak akses berhasil diperbarui!']);
        } catch (ValidationException $e) {
            return response()->json([
                'detail' => collect($e->errors())->flatten()->first() ?: 'Validasi gagal',
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'detail' => 'Gagal memperbarui user: ' . $e->getMessage(),
            ], 500);
        }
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
