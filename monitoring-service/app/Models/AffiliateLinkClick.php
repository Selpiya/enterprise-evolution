<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AffiliateLinkClick extends Model
{
    protected $fillable = [
        'click_id',
        'link_id',
        'affiliate_code',
        'creator_id',
        'campaign_id',
        'clicked_at',
    ];

    protected $casts = [
        'clicked_at' => 'datetime',
    ];
}
