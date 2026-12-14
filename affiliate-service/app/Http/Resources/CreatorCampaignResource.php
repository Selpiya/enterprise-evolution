<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CreatorCampaignResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'creator_id' => $this->creator_id,

            'creator' => $this->whenLoaded(
                'creator',
                fn () => [
                    'name' => $this->creator->name,
                    'email' => $this->creator->email,
                ]
            ),

            'campaign_id' => $this->campaign_id,

            'status' => $this->status,

            'joined_at' => $this->joined_at?->toISOString(),

            'created_at' => $this->created_at?->toISOString(),

            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
