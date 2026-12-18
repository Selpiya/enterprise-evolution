<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payout extends Model
{
    public const MIN_AMOUNT = 10000;
    public const MAX_AMOUNT = 10000000;

    protected $fillable = [
        'payout_id',
        'creator_id',
        'amount',
        'payment_method',
        'status',
        'notes',
        'paid_at',
    ];

    protected $casts = [
        'amount' => 'integer',
        'paid_at' => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(Creator::class, 'creator_id', 'creator_id');
    }
}