<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\SimpanCampaignRequest;
use App\Http\Requests\PerbaruiCampaignRequest;
use App\Http\Resources\CampaignResource;
use App\Models\Campaign;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CampaignController extends Controller
{
    // Menampilkan daftar campaign.
    public function index(Request $request)
    {
        $filter = $request->validate([
            'brand_id' => [
                'sometimes',
                'integer',
                'exists:brands,id',
            ],

            'status' => [
                'sometimes',
                'string',
                'max:20',
            ],
        ]);

        $query = Campaign::query()
            ->with(['brand', 'products.brand'])
            ->orderByDesc('created_at');

        if (isset($filter['brand_id'])) {
            $query->where(
                'brand_id',
                $filter['brand_id']
            );
        }

        if (isset($filter['status'])) {
            $query->where(
                'status',
                $filter['status']
            );
        }

        $perPage = min(
            max((int) $request->query('per_page', 15), 1),
            100
        );

        return CampaignResource::collection(
            $query->paginate($perPage)
        );
    }

    // Membuat campaign baru.
    public function store(SimpanCampaignRequest $request)
    {
        $validated = $request->validated();

        $productIds = $validated['product_ids'];

        unset($validated['product_ids']);

        $campaign = DB::transaction(function () use (
            $validated,
            $productIds
        ) {
            $campaign = Campaign::create([
                'campaign_id' => 'CMP-' . strtoupper(
                    (string) Str::uuid()
                ),

                'brand_id' => $validated['brand_id'],

                'name' => $validated['name'],

                'description' => $validated['description'] ?? null,

                'destination_url' => $validated['destination_url'],

                'start_date' => $validated['start_date'],

                'end_date' => $validated['end_date'],

                'status' => $validated['status'] ?? 'draft',
            ]);

            $campaign->products()->sync($productIds);

            return $campaign->load([
                'brand',
                'products.brand',
            ]);
        });

        return (new CampaignResource($campaign))
            ->response()
            ->setStatusCode(201);
    }

    // Menampilkan detail campaign.
    public function show(Campaign $campaign)
    {
        return new CampaignResource(
            $campaign->load([
                'brand',
                'products.brand',
            ])
        );
    }

    // Memperbarui campaign.
    public function update(
        PerbaruiCampaignRequest $request,
        Campaign $campaign
    ) {
        $validated = $request->validated();

        $productIds = $validated['product_ids'] ?? null;

        unset($validated['product_ids']);

        DB::transaction(function () use (
            $campaign,
            $validated,
            $productIds
        ) {
            $campaign->update($validated);

            if ($productIds !== null) {
                $campaign->products()->sync($productIds);
            }
        });

        return new CampaignResource(
            $campaign->refresh()->load([
                'brand',
                'products.brand',
            ])
        );
    }
}
