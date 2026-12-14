<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Campaign extends Model
{
    protected $fillable = [
        'campaign_id',
        'brand_id',
        'name',
        'description',
        'destination_url',
        'start_date',
        'end_date',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    // Menggunakan campaign_id untuk Route Model Binding.
    public function getRouteKeyName(): string
    {
        return 'campaign_id';
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(
            Product::class,
            'campaign_products',
            'campaign_id',
            'product_id',
            'campaign_id',
            'id'
        )->withTimestamps();
    }

    public function creators(): BelongsToMany
    {
        return $this->belongsToMany(
            Creator::class,
            'creator_campaigns',
            'campaign_id',
            'creator_id',
            'campaign_id',
            'creator_id'
        )->withPivot([
            'id',
            'status',
            'joined_at',
        ])->withTimestamps();
    }

    public function creatorParticipations(): HasMany
    {
        return $this->hasMany(
            CreatorCampaign::class,
            'campaign_id',
            'campaign_id'
        );
    }

    public function affiliateLinks(): HasMany
    {
        return $this->hasMany(
            AffiliateLink::class,
            'campaign_id',
            'campaign_id'
        );
    }
}