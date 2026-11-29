<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * Login guru untuk REST API. Token asli hanya dikirim sekali di respons ini;
     * database menyimpan hash SHA-256-nya, sehingga token tidak bisa dibaca dari database.
     */
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $guru = Guru::where('email', $validated['email'])->first();

        if (!$guru || !$guru->password || !Hash::check($validated['password'], $guru->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau password salah',
            ], 401);
        }

        $token = Str::random(60);
        $guru->forceFill(['api_token' => hash('sha256', $token)])->save();

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil',
            'data' => [
                'token' => $token,
                'token_type' => 'Bearer',
                'guru' => $guru->only(['id', 'nama', 'email']),
            ],
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Data guru yang sedang login',
            'data' => $request->user()->only(['id', 'nama', 'email']),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->forceFill(['api_token' => null])->save();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil, token tidak berlaku lagi',
        ]);
    }
}
