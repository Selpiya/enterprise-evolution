<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\CreatorIdentityMapping;
use App\Http\Controllers\Controller;
use App\Http\Requests\SimpanAffiliateLinkRequest;
use App\Http\Resources\AffiliateLinkResource;
use App\Models\AffiliateLink;
use App\Models\Campaign;
use App\Models\CreatorCampaign;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class AffiliateLinkController extends Controller
{
    // Menampilkan seluruh affiliate link.
    public function index(Request $request)
    {
        $perPage = min(
            max((int) $request->query('per_page', 15), 1),
            100
        );

        $query = AffiliateLink::query()
            ->orderByDesc('created_at');

        if ($request->filled('creator_id')) {
            $query->where(
                'creator_id',
                $request->query('creator_id')
            );
        }

        if ($request->filled('campaign_id')) {
            $query->where(
                'campaign_id',
                $request->query('campaign_id')
            );
        }

        if ($request->filled('status')) {
            $query->where(
                'status',
                $request->query('status')
            );
        }

        return AffiliateLinkResource::collection(
            $query->paginate($perPage)
        );
    }

    // Membuat affiliate link baru oleh Admin.
    public function store(SimpanAffiliateLinkRequest $request)
    {
        $validated = $request->validated();

        $subject = $request->attributes->get('jwt_subject');

        if (! is_string($subject) || $subject === '') {
            return response()->json([
                'type' => 'https://example.com/problems/invalid-subject',
                'title' => 'Identitas tidak valid',
                'status' => 401,
                'detail' => 'Identitas Admin tidak ditemukan.',
            ], 401, [
                'Content-Type' => 'application/problem+json',
            ]);
        }

        $affiliateLink = DB::transaction(function () use (
            $validated,
            $subject
        ) {

            // Memastikan Creator masih terdaftar aktif
            // pada Campaign.
            $participation = CreatorCampaign::query()
                ->where('creator_id', $validated['creator_id'])
                ->where('campaign_id', $validated['campaign_id'])
                ->where('status', 'active')
                ->lockForUpdate()
                ->first();

            if (! $participation) {
                throw ValidationException::withMessages([
                    'creator_id' => [
                        'Creator tidak memiliki keikutsertaan aktif pada Campaign ini.'
                    ],
                ]);
            }

            // Memastikan satu Creator hanya memiliki
            // satu link untuk setiap Campaign.
            $existing = AffiliateLink::query()
                ->where('creator_id', $validated['creator_id'])
                ->where('campaign_id', $validated['campaign_id'])
                ->exists();

            if ($existing) {
                throw ValidationException::withMessages([
                    'creator_id' => [
                        'Creator sudah memiliki affiliate link untuk Campaign ini.'
                    ],
                ]);
            }

           $campaign = Campaign::query()
		    ->where('campaign_id', $validated['campaign_id'])
		    ->lockForUpdate()
		    ->firstOrFail();

		// Memastikan Campaign berstatus aktif.
		if ($campaign->status !== 'active') {
		    throw ValidationException::withMessages([
		        'campaign_id' => [
		            'Campaign harus berstatus active untuk membuat affiliate link.'
		        ],
		    ]);
		}

		// Memastikan Campaign memiliki Destination URL.
		if (blank($campaign->destination_url)) {
		    throw ValidationException::withMessages([
		        'campaign_id' => [
		            'Campaign belum memiliki Destination URL.'
		        ],
		    ]);
		}

            // Membuat kode affiliate unik.
            $affiliateCode = $this->generateAffiliateCode();

            // Membuat identitas link.
            $linkId = 'LNK-' . Str::uuid()->toString();

            // Membuat URL affiliate.
            $affiliateUrl = url('/r/' . $affiliateCode);

            return AffiliateLink::create([
                'link_id' => $linkId,
                'creator_id' => $validated['creator_id'],
                'campaign_id' => $validated['campaign_id'],
                'affiliate_code' => $affiliateCode,
                'affiliate_url' => $affiliateUrl,
                'status' => 'active',
                'created_by_keycloak_sub' => $subject,
            ]);
        });

        return (new AffiliateLinkResource($affiliateLink))
            ->response()
            ->setStatusCode(201);
    }

    // Menampilkan detail affiliate link.
    public function show(AffiliateLink $affiliateLink)
    {
        return new AffiliateLinkResource($affiliateLink);
    }

   // Menampilkan affiliate link milik Creator yang sedang login.
    public function mine(Request $request)
    {
        // Mengambil identitas pengguna dari JWT.
        $subject = $request->attributes->get('jwt_subject');

        if (! is_string($subject) || trim($subject) === '') {
            return response()->json([
                'type' => 'https://example.com/problems/invalid-subject',
                'title' => 'Identitas tidak valid',
                'status' => 401,
                'detail' => 'Identitas Creator tidak ditemukan.',
            ], 401, [
                'Content-Type' => 'application/problem+json',
            ]);
        }

        // Mencari Creator ID berdasarkan Keycloak Subject.
        $creatorId = CreatorIdentityMapping::query()
            ->where('keycloak_sub', $subject)
            ->value('creator_id');

        if (! is_string($creatorId)) {
            return response()->json([
                'type' => 'https://example.com/problems/creator-identity-not-mapped',
                'title' => 'Identitas Creator belum terdaftar',
                'status' => 403,
                'detail' => 'Akun Creator belum terhubung dengan identitas Creator internal.',
            ], 403, [
                'Content-Type' => 'application/problem+json',
            ]);
        }

        // Membatasi jumlah data per halaman.
        $perPage = min(
            max((int) $request->query('per_page', 10), 1),
            100
        );

        // Mengambil hanya affiliate link milik Creator yang login.
        $links = AffiliateLink::query()
            ->with('campaign')
            ->where('creator_id', $creatorId)
            ->orderByDesc('created_at')
            ->paginate($perPage);

        return response()->json([
            'data' => $links->getCollection()
                ->map(function (AffiliateLink $link) {
                    return [
                        'link_id' => $link->link_id,
                        'campaign_id' => $link->campaign_id,

                        'campaign_name' => $link->campaign?->name,

                        'affiliate_code' => $link->affiliate_code,
                        'affiliate_url' => $link->affiliate_url,
                        'status' => $link->status,

                        'created_at' => $link->created_at?->toIso8601String(),
                    ];
                })
                ->values(),

            'meta' => [
                'current_page' => $links->currentPage(),
                'last_page' => $links->lastPage(),
                'per_page' => $links->perPage(),
                'total' => $links->total(),
            ],
        ]);
    }

    // Menghasilkan kode affiliate unik.
    private function generateAffiliateCode(): string
    {
        do {
            $code = Str::upper(Str::random(10));

            $exists = AffiliateLink::query()
                ->where('affiliate_code', $code)
                ->exists();

        } while ($exists);

        return $code;
    }
}
