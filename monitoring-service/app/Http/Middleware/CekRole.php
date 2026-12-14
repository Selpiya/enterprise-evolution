<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekRole
{
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response {

        // Pastikan pengguna sudah melewati autentikasi JWT.
        if ($request->attributes->get('jwt_claims') === null) {
            return $this->tolak(
                401,
                'belum-terautentikasi',
                'Belum terautentikasi',
                'Autentikasi diperlukan sebelum mengakses layanan.'
            );
        }

        // Mengambil role pengguna dari JWT.
        $rolesPengguna = (array) $request->attributes->get(
            'jwt_roles',
            []
        );

        // Memeriksa apakah pengguna memiliki salah satu role yang diizinkan.
        if (
            empty($roles) ||
            empty(array_intersect($roles, $rolesPengguna))
        ) {
            return $this->tolak(
                403,
                'akses-ditolak',
                'Akses ditolak',
                'Anda tidak memiliki hak akses untuk melakukan operasi ini.'
            );
        }

        return $next($request);
    }

    private function tolak(
        int $status,
        string $slug,
        string $judul,
        string $detail
    ): Response {

        return response()->json([
            'type' => "https://example.com/problems/{$slug}",
            'title' => $judul,
            'status' => $status,
            'detail' => $detail,
        ], $status, [
            'Content-Type' => 'application/problem+json',
        ]);
    }
}