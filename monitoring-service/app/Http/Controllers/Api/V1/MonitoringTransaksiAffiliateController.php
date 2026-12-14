<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\CreatorIdentityMapping;
use App\Models\TransaksiAffiliate;
use App\Models\AffiliateLinkClick;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class MonitoringTransaksiAffiliateController extends Controller
{
    // Ringkasan seluruh transaksi untuk Admin.
    public function ringkasan(): JsonResponse
    {
        return response()->json([
            'data' => [
                'total_transaksi' => TransaksiAffiliate::count(),

                'total_nominal_transaksi' =>
                    TransaksiAffiliate::sum('nominal_transaksi'),

                'total_nmv' => TransaksiAffiliate::sum('nmv'),

                'total_creator' => TransaksiAffiliate::distinct(
                    'creator_id'
                )->count('creator_id'),

                'total_campaign' => TransaksiAffiliate::distinct(
                    'campaign_id'
                )->count('campaign_id'),
            ],
        ]);
    }

    // Daftar transaksi untuk Admin.
    public function index(Request $request): JsonResponse
    {
        $filter = $request->validate([
            'creator_id' => ['nullable', 'string'],
            'campaign_id' => ['nullable', 'string'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_akhir' => [
                'nullable',
                'date',
                'after_or_equal:tanggal_mulai',
            ],
        ]);

        $query = TransaksiAffiliate::query();

        $query->when(
            $filter['creator_id'] ?? null,
            fn ($q, $value) => $q->where('creator_id', $value)
        );

        $query->when(
            $filter['campaign_id'] ?? null,
            fn ($q, $value) => $q->where('campaign_id', $value)
        );

        $query->when(
            $filter['tanggal_mulai'] ?? null,
            fn ($q, $value) => $q->whereDate('occurred_at', '>=', $value)
        );

        $query->when(
            $filter['tanggal_akhir'] ?? null,
            fn ($q, $value) => $q->whereDate('occurred_at', '<=', $value)
        );

        $transaksi = $query
            ->orderByDesc('occurred_at')
            ->paginate(
                min(max((int) $request->query('per_page', 15), 1), 100)
            );

        return response()->json([
            'data' => $transaksi->items(),

            'meta' => [
                'current_page' => $transaksi->currentPage(),
                'last_page' => $transaksi->lastPage(),
                'per_page' => $transaksi->perPage(),
                'total' => $transaksi->total(),
            ],
        ]);
    }

    // Detail transaksi untuk Admin.
    public function show(string $transaction_id): JsonResponse
    {
        $transaksi = TransaksiAffiliate::where(
            'transaction_id',
            $transaction_id
        )->first();

        if (! $transaksi) {
            return response()->json([
                'type' => 'https://example.com/problems/not-found',
                'title' => 'Transaksi Tidak Ditemukan',
                'status' => 404,
                'detail' => 'Data transaksi affiliate tidak ditemukan.',
            ], 404, [
                'Content-Type' => 'application/problem+json',
            ]);
        }

        return response()->json([
            'data' => $transaksi,
        ]);
    }

    // Mengambil Creator ID berdasarkan identitas JWT.
    private function resolveCreatorId(Request $request): ?string
    {
        $subject = $request->attributes->get('jwt_subject');

        if (! is_string($subject) || trim($subject) === '') {
            return null;
        }

        $creatorId = CreatorIdentityMapping::query()
            ->where('keycloak_sub', $subject)
            ->value('creator_id');

        return is_string($creatorId) ? $creatorId : null;
    }

    // Respons jika identitas Creator belum terdaftar.
    private function identityNotMapped(): JsonResponse
    {
        return response()->json([
            'type' => 'https://example.com/problems/creator-identity-not-mapped',
            'title' => 'Identitas Creator belum terdaftar',
            'status' => 403,
            'detail' => 'Akun Creator belum terhubung dengan identitas Creator internal.',
        ], 403, [
            'Content-Type' => 'application/problem+json',
        ]);
    }

    // Ringkasan performa Creator yang sedang login.
    public function ringkasanSaya(Request $request): JsonResponse
    {
        $creatorId = $this->resolveCreatorId($request);

        if (! $creatorId) {
            return $this->identityNotMapped();
        }

        $query = TransaksiAffiliate::where(
            'creator_id',
            $creatorId
        );

        $clickQuery = AffiliateLinkClick::where(
            'creator_id',
            $creatorId
        );

        return response()->json([
            'data' => [
                'creator_id' => $creatorId,

                // Ringkasan transaksi.
                'total_transaksi' => (clone $query)->count(),

                'total_nominal_transaksi' =>
                    (clone $query)->sum('nominal_transaksi'),

                'total_nmv' =>
                    (clone $query)->sum('nmv'),

                'total_campaign' => (clone $query)
                    ->distinct('campaign_id')
                    ->count('campaign_id'),

                // Ringkasan klik affiliate.
                'total_klik' => (clone $clickQuery)->count(),

                'total_link_diklik' => (clone $clickQuery)
                    ->distinct('link_id')
                    ->count('link_id'),

                'total_campaign_diklik' => (clone $clickQuery)
                    ->distinct('campaign_id')
                    ->count('campaign_id'),
            ],
        ]);
    }

    // Riwayat transaksi Creator yang sedang login.
    public function transaksiSaya(Request $request): JsonResponse
    {
        $creatorId = $this->resolveCreatorId($request);

        if (! $creatorId) {
            return $this->identityNotMapped();
        }

        $perPage = min(
            max((int) $request->query('per_page', 10), 1),
            100
        );

        $transaksi = TransaksiAffiliate::where(
            'creator_id',
            $creatorId
        )
            ->orderByDesc('occurred_at')
            ->paginate($perPage);

        return response()->json([
            'data' => $transaksi->items(),

            'meta' => [
                'current_page' => $transaksi->currentPage(),
                'last_page' => $transaksi->lastPage(),
                'per_page' => $transaksi->perPage(),
                'total' => $transaksi->total(),
            ],
        ]);
    }

    // Riwayat klik affiliate link Creator yang sedang login.
    public function klikSaya(Request $request): JsonResponse
    {
        $creatorId = $this->resolveCreatorId($request);

        if (! $creatorId) {
            return $this->identityNotMapped();
        }

        $perPage = min(
            max((int) $request->query('per_page', 10), 1),
            100
        );

        $clicks = AffiliateLinkClick::query()
            ->where('creator_id', $creatorId)
            ->select([
                'click_id',
                'link_id',
                'affiliate_code',
                'campaign_id',
                'clicked_at',
            ])
            ->orderByDesc('clicked_at')
            ->paginate($perPage);

        return response()->json([
            'data' => $clicks->items(),

            'meta' => [
                'current_page' => $clicks->currentPage(),
                'last_page' => $clicks->lastPage(),
                'per_page' => $clicks->perPage(),
                'total' => $clicks->total(),
            ],
        ]);
    }
}