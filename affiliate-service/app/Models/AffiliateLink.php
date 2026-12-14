<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AffiliateLink extends Model
{
    protected $fillable = [
        'link_id',
        'creator_id',
        'campaign_id',
        'affiliate_code',
        'affiliate_url',
        'status',
        'created_by_keycloak_sub',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(
            Creator::class,
            'creator_id',
            'creator_id'
        );
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(
            Campaign::class,
            'campaign_id',
            'campaign_id'
        );
    }
}
