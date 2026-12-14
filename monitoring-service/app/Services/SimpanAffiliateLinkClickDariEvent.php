<?php

namespace App\Services;

use App\Models\AffiliateLinkClick;
use Illuminate\Support\Carbon;
use InvalidArgumentException;

class SimpanAffiliateLinkClickDariEvent
{
    public function handle(array $data): AffiliateLinkClick
    {
        $requiredFields = [
            'click_id',
            'link_id',
            'affiliate_code',
            'creator_id',
            'campaign_id',
            'clicked_at',
        ];

        foreach ($requiredFields as $field) {
            if (
                !isset($data[$field]) ||
                !is_string($data[$field]) ||
                trim($data[$field]) === ''
            ) {
                throw new InvalidArgumentException(
                    "Field {$field} wajib diisi."
                );
            }
        }

        return AffiliateLinkClick::firstOrCreate(
            [
                'click_id' => $data['click_id'],
            ],
            [
                'link_id' => $data['link_id'],
                'affiliate_code' => $data['affiliate_code'],
                'creator_id' => $data['creator_id'],
                'campaign_id' => $data['campaign_id'],
                'clicked_at' => Carbon::parse($data['clicked_at']),
            ]
        );
    }
}
