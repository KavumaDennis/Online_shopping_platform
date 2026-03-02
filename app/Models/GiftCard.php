<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GiftCard extends Model
{
    protected $fillable = [
        'code',
        'amount',
        'is_redeemed',
        'redeemer_id',
        'redeemed_at',
        'purchaser_id',
        'recipient_email',
        'message',
        'is_purchased'
    ];

    protected $casts = [
        'redeemed_at' => 'datetime',
        'is_redeemed' => 'boolean',
        'is_purchased' => 'boolean',
    ];

    public function redeemer()
    {
        return $this->belongsTo(User::class, 'redeemer_id');
    }

    public function purchaser()
    {
        return $this->belongsTo(User::class, 'purchaser_id');
    }
}
