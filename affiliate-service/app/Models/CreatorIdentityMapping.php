<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CreatorIdentityMapping extends Model
{
    protected $fillable = [
        'keycloak_sub',
        'creator_id',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(
            Creator::class,
            'creator_id',
            'creator_id'
        );
    }
}
