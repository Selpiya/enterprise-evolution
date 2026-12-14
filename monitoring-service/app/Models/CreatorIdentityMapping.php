<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CreatorIdentityMapping extends Model
{
    protected $fillable = [
        'keycloak_sub',
        'creator_id',
    ];
}
