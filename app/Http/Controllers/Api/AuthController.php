<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    /**
     * Register User Baru
     */
    public function register(Request $request)
    {
        // 1. Validasi Input
        $validator = Validator::make($request->all(), [
            'name'      => 'required|string|max:255',
            'email'     => 'required|string|email|max:255|unique:users',
            'password'  => 'required|string|min:6|confirmed', // butuh password_confirmation
        ]);

        // 2. Jika Validasi Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // 3. Simpan User ke Database
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // 4. Respon Berhasil
        return response()->json([
            'status'  => 'Success',
            'message' => 'User berhasil didaftarkan',
            'data'    => $user
        ], 201);
    }

    /**
     * lIHAT YG LAGI LOGIN
     */
    public function me()
{
    return response()->json([
        'status' => 'Success',
        'data'   => auth()->guard('api')->user()
    ]);
}

    /**
     * Login User
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'     => 'required|email',
            'password'  => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $credentials = $request->only('email', 'password');

        if (!$token = auth()->guard('api')->attempt($credentials)) {
            return response()->json([
                'status'  => 'Failed',
                'message' => 'Email atau Password salah'
            ], 401);
        }

        return response()->json([
            'status' => 'Success',
            'user'   => auth()->guard('api')->user(),
            'token'  => $token
        ], 200);
    }

    /**
     * Logout User
     */
    public function logout()
    {
        auth()->guard('api')->logout();

        return response()->json([
            'status'  => 'Success',
            'message' => 'Berhasil logout'
        ]);
    }
}
