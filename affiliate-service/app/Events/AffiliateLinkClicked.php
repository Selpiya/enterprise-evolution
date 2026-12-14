<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;

class AffiliateLinkClicked
{
    use Dispatchable;

    public function __construct(
        public string $clickId,
        public string $linkId,
        public string $affiliateCode,
        public string $creatorId,
        public string $campaignId,
        public string $clickedAt,
    ) {
    }

    public function payload(): array
    {
        return [
            'click_id' => $this->clickId,
            'link_id' => $this->linkId,
            'affiliate_code' => $this->affiliateCode,
            'creator_id' => $this->creatorId,
            'campaign_id' => $this->campaignId,
            'clicked_at' => $this->clickedAt,
        ];
    }
}
