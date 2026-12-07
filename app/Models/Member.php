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

    // Display order on the landing page: leadership first, plain members last.
    public const JABATAN_RANK = [
        'ketua_chapter' => 1,
        'wakil_ketua' => 2,
        'road_captain' => 3,
        'mekanik' => 4,
        'sweeper' => 5,
        'member' => 6,
    ];

    public const JABATAN_ICONS = [
        'ketua_chapter' => 'workspace_premium',
        'wakil_ketua' => 'verified',
        'road_captain' => 'route',
        'mekanik' => 'build',
        'sweeper' => 'shield',
    ];

    // Structural rule: one chapter has exactly one ketua and one wakil.
    // Other jabatan roles may be held by any number of riders.
    public const JABATAN_SINGLE = ['ketua_chapter', 'wakil_ketua'];

    // The admin account's own member profile is shown with a dedicated
    // "Admin" chip on the landing page, outside the chapter hierarchy.
    public const ADMIN_LABEL = 'Admin';
    public const ADMIN_ICON = 'admin_panel_settings';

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

    public function renewalRequests(): HasMany
    {
        return $this->hasMany(RenewalRequest::class);
    }

    public function registrationPayments(): HasMany
    {
        return $this->hasMany(RegistrationPayment::class);
    }

    public function isAdminProfile(): bool
    {
        return $this->user?->isAdmin() ?? false;
    }
}
