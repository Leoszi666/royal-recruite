<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MembershipCard extends Model
{
    public const STATUS_ACTIVE = 'active';

    protected $fillable = [
        'member_id',
        'card_number',
        'issued_at',
        'expired_at',
        'status',
    ];

    protected $casts = [
        'issued_at' => 'date',
        'expired_at' => 'date',
    ];
}
