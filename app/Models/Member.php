<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Member extends Model
{
    use SoftDeletes;

    public const JABATAN = ['member', 'ketua_chapter', 'wakil_ketua', 'road_captain', 'sweeper', 'mekanik'];

    public const JABATAN_LABELS = [
        'member' => 'Member',
        'ketua_chapter' => 'Ketua Chapter',
        'wakil_ketua' => 'Wakil Ketua',
        'road_captain' => 'Road Captain',
        'sweeper' => 'Sweeper',
        'mekanik' => 'Mekanik',
    ];

    protected $fillable = [
        'user_id',
        'chapter_id',
        'name',
        'phone',
        'bike',
        'member_code',
        'jabatan',
        'photo_path',
        'signature_path',
        'joined_at',
    ];

    protected $casts = [
        'joined_at' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function chapter(): BelongsTo
    {
        return $this->belongsTo(Chapter::class);
    }

    public function cards(): HasMany
    {
        return $this->hasMany(MembershipCard::class);
    }

    public function activeCard(): ?MembershipCard
    {
        return $this->cards()->where('status', 'active')->first();
    }

    public function jabatanLabel(): string
    {
        return self::JABATAN_LABELS[$this->jabatan] ?? 'Member';
    }
}
