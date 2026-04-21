<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Firebase\JWT\JWT;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class UserController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validasi inputan
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->messages(), 422);
        }

        $validated = $validator->validated();

        // 2. Cek email dan password ke database
        if (Auth::attempt($validated)) {
            
            // 3. Isi data (payload) yang mau dimasukin ke dalam token
            $payload = [
                'name' => 'Administrator',
                'role' => 'admin',
                'iat' => Carbon::now()->timestamp, // waktu token dibuat
                'exp' => Carbon::now()->addHours(2)->timestamp // token mati dalam 2 jam
            ];

            // 4. Generate token pake Secret Key dari file .env
            // Pastiin di .env ada JWT_SECRET_KEY
            $token = JWT::encode($payload, env('JWT_SECRET_KEY'), 'HS256');

            return response()->json([
                'msg' => 'Token berhasil dibuat',
                'data' => 'Bearer ' . $token
            ], 200);

        } else {
            // 5. Response kalau login gagal
            return response()->json([
                'msg' => 'Email atau password salah'
            ], 422);
        }
    }
}