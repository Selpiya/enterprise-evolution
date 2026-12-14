<?php

namespace App\Http\Middleware;

use Closure;
use Firebase\JWT\JWK;
use Firebase\JWT\JWT;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response;
use Throwable;
use RuntimeException;

class VerifikasiJwt
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        if (! $token) {
            return $this->tolak(
                401,
                'token-tidak-ada',
                'Token tidak ada',
                'Sertakan header Authorization: Bearer <access token>.',
                'Bearer realm="bintang-agency"'
            );
        }

        try {
            JWT::$leeway = config('oidc.leeway', 30);

            $klaim = JWT::decode(
                $token,
                JWK::parseKeySet($this->jwks())
            );

        } catch (Throwable $e) {
            return $this->tolak(
                401,
                'token-tidak-valid',
                'Token tidak valid',
                'Access token tidak valid atau tidak dapat diverifikasi.',
                'Bearer error="invalid_token"'
            );
        }

        $audience = (array) ($klaim->aud ?? []);

        if (
            ($klaim->iss ?? null) !== config('oidc.issuer') ||
            ! in_array(config('oidc.audience'), $audience, true)
        ) {
            return $this->tolak(
                401,
                'token-tidak-valid',
                'Token tidak valid',
                'Token bukan berasal dari penerbit terpercaya atau tidak ditujukan untuk layanan ini.',
                'Bearer error="invalid_token"'
            );
        }

        // Mengambil role dari JWT Keycloak.
        $roles = $klaim->realm_access->roles ?? [];

        // Menyimpan identitas pengguna untuk kebutuhan otorisasi.
        $request->attributes->set('jwt_claims', $klaim);
        $request->attributes->set('jwt_roles', $roles);
        $request->attributes->set('jwt_subject', $klaim->sub ?? null);
        $request->attributes->set('jwt_client', $klaim->azp ?? null);

        return $next($request);
    }

    private function jwks(): array
    {
        return Cache::remember(
            'oidc.jwks.' . sha1(config('oidc.jwks_url')),
            600,
            function () {

                $response = Http::timeout(5)
                    ->acceptJson()
                    ->get(config('oidc.jwks_url'))
                    ->throw();

                $jwks = $response->json();

                if (
                    ! is_array($jwks) ||
                    ! isset($jwks['keys']) ||
                    ! is_array($jwks['keys'])
                ) {
                    throw new RuntimeException('Format JWKS tidak valid.');
                }

                // Hanya menggunakan kunci untuk tanda tangan.
                $jwks['keys'] = array_values(array_filter(
                    $jwks['keys'],
                    fn ($key) => ($key['use'] ?? 'sig') === 'sig'
                ));

                if (empty($jwks['keys'])) {
                    throw new RuntimeException('Kunci tanda tangan JWKS tidak tersedia.');
                }

                return $jwks;
            }
        );
    }

    private function tolak(
        int $status,
        string $slug,
        string $judul,
        string $detail,
        string $tantangan
    ): Response {

        return response()->json([
            'type' => "https://example.com/problems/{$slug}",
            'title' => $judul,
            'status' => $status,
            'detail' => $detail,
        ], $status, [
            'Content-Type' => 'application/problem+json',
            'WWW-Authenticate' => $tantangan,
        ]);
    }
}