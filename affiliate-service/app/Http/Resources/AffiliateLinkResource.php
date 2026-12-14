<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AffiliateLinkResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'link_id' => $this->link_id,
            'creator_id' => $this->creator_id,
            'campaign_id' => $this->campaign_id,
            'affiliate_code' => $this->affiliate_code,
            'affiliate_url' => $this->affiliate_url,
            'status' => $this->status,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
