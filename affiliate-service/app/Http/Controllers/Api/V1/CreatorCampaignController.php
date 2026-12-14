<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\SimpanCreatorCampaignRequest;
use App\Http\Requests\PerbaruiCreatorCampaignRequest;
use App\Http\Resources\CreatorCampaignResource;
use App\Models\Campaign;
use App\Models\CreatorCampaign;
use App\Models\CreatorIdentityMapping;
use Illuminate\Http\Request;

class CreatorCampaignController extends Controller
{
    // Menampilkan creator dalam campaign.
    public function index(Request $request, Campaign $campaign)
    {
        $perPage = min(
            max((int) $request->query('per_page', 15), 1),
            100
        );

        $creators = $campaign->creatorParticipations()
            ->with('creator')
            ->orderByDesc('joined_at')
            ->paginate($perPage);

        return CreatorCampaignResource::collection($creators);
    }


    // Menampilkan campaign milik Creator yang sedang login.
    public function mine(Request $request)
    {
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

        $creatorId = CreatorIdentityMapping::query()
            ->where('keycloak_sub', $subject)
            ->value('creator_id');

        if (! is_string($creatorId)) {
            return response()->json([
                'type' => 'https://example.com/problems/creator-identity-not-mapped',
                'title' => 'Identitas Creator belum terdaftar',
                'status' => 403,
                'detail' => 'Akun Creator belum terhubung dengan identitas internal.',
            ], 403, [
                'Content-Type' => 'application/problem+json',
            ]);
        }

        $perPage = min(
            max((int) $request->query('per_page', 20), 1),
            100
        );

        $campaigns = CreatorCampaign::query()
            ->with('campaign')
            ->where('creator_id', $creatorId)
            ->orderByDesc('joined_at')
            ->paginate($perPage);

        return response()->json([
            'data' => $campaigns->getCollection()
                ->map(function (CreatorCampaign $participation) {
                    $campaign = $participation->campaign;

                    return [
                        'campaign_id' => $participation->campaign_id,
                        'campaign_name' => $campaign?->name,
                        'description' => $campaign?->description,
                        'start_date' => $campaign?->start_date?->toDateString(),
                        'end_date' => $campaign?->end_date?->toDateString(),
                        'campaign_status' => $campaign?->status,
                        'participation_status' => $participation->status,
                        'joined_at' => $participation->joined_at?->toIso8601String(),
                    ];
                })
                ->values(),

            'meta' => [
                'current_page' => $campaigns->currentPage(),
                'last_page' => $campaigns->lastPage(),
                'per_page' => $campaigns->perPage(),
                'total' => $campaigns->total(),
            ],
        ]);
    }

    // Menetapkan creator ke campaign.
    public function store(
        SimpanCreatorCampaignRequest $request,
        Campaign $campaign
    ) {
        $participation = $campaign->creatorParticipations()->create([
            'creator_id' => $request->validated()['creator_id'],
            'status' => 'active',
            'joined_at' => now(),
        ]);

        return (new CreatorCampaignResource(
            $participation->load('creator')
        ))
            ->response()
            ->setStatusCode(201);
    }

    // Mengubah status keikutsertaan creator.
    public function update(
        PerbaruiCreatorCampaignRequest $request,
        Campaign $campaign,
        string $creator
    ) {
        $participation = $campaign->creatorParticipations()
            ->where('creator_id', $creator)
            ->firstOrFail();

        $participation->update(
            $request->validated()
        );

        return new CreatorCampaignResource(
            $participation->refresh()->load('creator')
        );
    }
}
