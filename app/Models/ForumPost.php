<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ForumPost extends Model
{
    use SoftDeletes;

    public const CATEGORIES = ['teknis', 'touring', 'keanggotaan'];

    public const CATEGORY_LABELS = [
        'teknis' => 'Teknis',
        'touring' => 'Touring',
        'keanggotaan' => 'Keanggotaan',
    ];

    protected $fillable = [
        'user_id',
        'chapter_id',
        'category',
        'title',
        'body',
        'image_path',
        'is_solved',
        'is_pinned',
        'is_flagged',
        'official_reply',
    ];

    protected $casts = [
        'is_solved' => 'boolean',
        'is_pinned' => 'boolean',
        'is_flagged' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function chapter(): BelongsTo
    {
        return $this->belongsTo(Chapter::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(ForumComment::class)->whereNull('parent_id');
    }

    public function allComments(): HasMany
    {
        return $this->hasMany(ForumComment::class);
    }

    public function votes(): MorphMany
    {
        return $this->morphMany(Vote::class, 'votable');
    }
}
