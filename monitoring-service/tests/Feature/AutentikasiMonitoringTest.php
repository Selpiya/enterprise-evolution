<?php

namespace Tests\Feature;

use App\Models\TransaksiAffiliate;
use Firebase\JWT\JWT;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AutentikasiMonitoringTest extends TestCase
{
    use RefreshDatabase;

    private static $kunci;
    private static $kunciLain;

    protected function setUp(): void
    {
        parent::setUp();

        self::$kunci ??= openssl_pkey_get_private(
            file_get_contents(base_path('tests/Fixtures/kunci-keycloak-uji.pem'))
        );

        self::$kunciLain ??= openssl_pkey_get_private(
            file_get_contents(base_path('tests/Fixtures/kunci-penyerang-uji.pem'))
        );

        $rsa = openssl_pkey_get_details(self::$kunci)['rsa'];

        $b64 = fn ($x) => rtrim(
            strtr(base64_encode($x), '+/', '-_'),
            '='
        );

        Cache::forget(
            'oidc.jwks.' . sha1(config('oidc.jwks_url'))
        );

        Http::fake([
            config('oidc.jwks_url') => Http::response([
                'keys' => [
                    [
                        'kty' => 'RSA',
                        'kid' => 'kunci-uji',
                        'use' => 'sig',
                        'alg' => 'RS256',
                        'n' => $b64($rsa['n']),
                        'e' => $b64($rsa['e']),
                    ],
                ],
            ]),
        ]);

        TransaksiAffiliate::create([
            'transaction_id' => 'TRX-MON001',
            'creator_id' => 'CRT-001',
            'campaign_id' => 'CMP-001',
            'nominal_transaksi' => 250000,
            'nmv' => 250000,
            'occurred_at' => now(),
        ]);
    }

    private function token(array $timpa = [], $kunci = null): string
    {
        $klaim = array_merge([
            'iss' => config('oidc.issuer'),
            'aud' => ['monitoring-api'],
            'azp' => 'monitoring-web',
            'sub' => 'admin-bintang',
            'realm_access' => [
                'roles' => ['admin'],
            ],
            'iat' => time(),
            'exp' => time() + 300,
        ], $timpa);

        return JWT::encode(
            $klaim,
            $kunci ?? self::$kunci,
            'RS256',
            'kunci-uji'
        );
    }

    // 1. Request tanpa token harus ditolak.

    public function test_tanpa_token_ditolak_401(): void
    {
        $this->getJson('/api/v1/monitoring/ringkasan')
            ->assertStatus(401);
    }

    // 2. Token dengan tanda tangan palsu harus ditolak.

    public function test_token_dengan_tanda_tangan_palsu_ditolak(): void
    {
        $this->withToken(
            $this->token([], self::$kunciLain)
        )->getJson('/api/v1/monitoring/ringkasan')
            ->assertStatus(401);
    }

    // 3. Token kedaluwarsa harus ditolak.

    public function test_token_kedaluwarsa_ditolak(): void
    {
        $this->withToken(
            $this->token([
                'iat' => time() - 900,
                'exp' => time() - 600,
            ])
        )->getJson('/api/v1/monitoring/ringkasan')
            ->assertStatus(401);
    }

    // 4. Token Affiliate tidak boleh digunakan di Monitoring.

    public function test_token_dengan_audience_affiliate_ditolak(): void
    {
        $this->withToken(
            $this->token([
                'aud' => ['affiliate-api'],
                'azp' => 'affiliate-web',
            ])
        )->getJson('/api/v1/monitoring/ringkasan')
            ->assertStatus(401);
    }

    // 5. Issuer yang salah harus ditolak.

    public function test_token_dari_issuer_lain_ditolak(): void
    {
        $this->withToken(
            $this->token([
                'iss' => 'http://penyerang.test/realms/fake',
            ])
        )->getJson('/api/v1/monitoring/ringkasan')
            ->assertStatus(401);
    }

    // 6. Creator tidak boleh mengakses Monitoring.

    public function test_creator_ditolak_dengan_status_403(): void
    {
        $this->withToken(
            $this->token([
                'sub' => 'creator-demo',
                'realm_access' => [
                    'roles' => ['creator'],
                ],
            ])
        )->getJson('/api/v1/monitoring/ringkasan')
            ->assertStatus(403);
    }

    // 7. Admin dengan token valid boleh mengakses Monitoring.

    public function test_admin_dengan_token_valid_dapat_mengakses_monitoring(): void
    {
        $this->withToken(
            $this->token()
        )->getJson('/api/v1/monitoring/transaksi-affiliate/TRX-MON001')
            ->assertOk()
            ->assertJsonPath('data.transaction_id', 'TRX-MON001');
    }
}