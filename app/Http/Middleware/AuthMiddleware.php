<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class AuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // 1. Ambil token dari header Authorization (Bearer Token)
        $jwt = $request->bearerToken();

        // 2. Cek jika token kosong atau string 'null'
        if ($jwt == 'null' || $jwt == '') {
            return response()->json([
                'msg' => 'Akses ditolak, token tidak memenuhi'
            ], 401);
        } else {
            try {
                // 3. Decode token pake Key yang ada di .env
                // Pastiin nama env-nya sama: JWT_SECRET_KEY
                $jwtDecoded = JWT::decode($jwt, new Key(env('JWT_SECRET_KEY'), 'HS256'));

                // 4. Cek apakah role-nya admin (sesuai isi payload saat login)
                if ($jwtDecoded->role == 'admin') {
                    return $next($request); // Lanjut ke proses berikutnya
                }

                // Jika bukan admin
                return response()->json([
                    'msg' => 'Akses ditolak, token tidak memenuhi'
                ], 401);

            } catch (\Exception $e) {
                // Jika token expired atau dimanipulasi
                return response()->json([
                    'msg' => 'Akses ditolak, token tidak valid atau expired'
                ], 401);
            }
        }
    }
}