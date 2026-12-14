<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Creator extends Model
{
    protected $fillable = [
        'creator_id',
        'name',
        'email',
        'phone',
        'status',
    ];

    public function identityMapping(): HasOne
    {
        return $this->hasOne(
            CreatorIdentityMapping::class,
            'creator_id',
            'creator_id'
        );
    }

    public function campaigns(): BelongsToMany
    {
        return $this->belongsToMany(
            Campaign::class,
            'creator_campaigns',
            'creator_id',
            'campaign_id',
            'creator_id',
            'campaign_id'
        )->withPivot([
            'id',
            'status',
            'joined_at',
        ])->withTimestamps();
    }

    public function affiliateLinks(): HasMany
    {
        return $this->hasMany(
            AffiliateLink::class,
            'creator_id',
            'creator_id'
        );
    }
}
