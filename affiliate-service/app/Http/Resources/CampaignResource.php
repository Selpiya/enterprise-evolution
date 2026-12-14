<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CampaignResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'campaign_id' => $this->campaign_id,

            'brand_id' => $this->brand_id,

            'brand' => $this->whenLoaded(
                'brand',
                fn () => [
                    'id' => $this->brand->id,
                    'name' => $this->brand->name,
                ]
            ),

            'name' => $this->name,

            'description' => $this->description,

            'destination_url' => $this->destination_url,

            'start_date' => $this->start_date?->toDateString(),

            'end_date' => $this->end_date?->toDateString(),

            'status' => $this->status,

            'products' => ProductResource::collection(
                $this->whenLoaded('products')
            ),

            'created_at' => $this->created_at?->toISOString(),

            'updated_at' => $this->updated_at?->toISOString(),

        ];
    }
}
