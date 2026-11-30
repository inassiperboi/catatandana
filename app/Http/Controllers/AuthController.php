<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::with('permission')->where('username', trim($request->username))->first();

        $passwordValid = false;
        if ($user) {
            if ($user->password === $request->password || Hash::check($request->password, $user->password)) {
                $passwordValid = true;
            }
        }

        if (!$user || !$passwordValid) {
            return response()->json(['detail' => 'Username atau password salah.'], 400);
        }

        if (!$user->is_active) {
            return response()->json(['detail' => 'Akun Anda dinonaktifkan oleh administrator.'], 403);
        }

        Auth::login($user);

        // Generate simple bearer token for stateless API requests as well
        $token = base64_encode(json_encode([
            'id' => $user->id,
            'role' => $user->role,
            'time' => time(),
        ]));

        $userData = $user->toArray();
        if ($user->permission) {
            $userData = array_merge($userData, $user->permission->toArray());
        }

        return response()->json([
            'message' => 'Login berhasil',
            'token' => $token,
            'user' => $userData,
        ]);
    }

    public function me(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            // Check authorization header token fallback
            $header = $request->header('Authorization');
            if ($header && str_starts_with($header, 'Bearer ')) {
                $payload = json_decode(base64_decode(substr($header, 7)), true);
                if (isset($payload['id'])) {
                    $user = User::with('permission')->find($payload['id']);
                }
            }
        }

        if (!$user || !$user->is_active) {
            return response()->json(['detail' => 'Sesi tidak valid atau telah berakhir.'], 401);
        }

        $userData = $user->toArray();
        if ($user->permission) {
            $userData = array_merge($userData, $user->permission->toArray());
        }

        return response()->json(['user' => $userData]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        return response()->json(['message' => 'Logout berhasil']);
    }
}
