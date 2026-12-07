<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Payment proof for the first membership term. The Rider Pass card is
// issued only after an admin verifies this payment.
class RegistrationPayment extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'member_id',
        'amount',
        'proof_path',
        'status',
        'decided_at',
        'note',
    ];

    protected $casts = [
        'amount' => 'integer',
        'decided_at' => 'datetime',
    ];

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }
}
