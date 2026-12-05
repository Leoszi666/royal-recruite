<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Event extends Model
{
    protected $fillable = [
        'chapter_id',
        'title',
        'subtitle',
        'vol_number',
        'event_date',
        'meeting_point',
        'location',
        'maps_url',
        'image_path',
        'description',
        'is_published',
    ];

    protected $casts = [
        'event_date' => 'date',
        'is_published' => 'boolean',
    ];

    public function chapter(): BelongsTo
    {
        return $this->belongsTo(Chapter::class);
    }

    public function scopeUpcoming($query): Builder
    {
        return $query->whereDate('event_date', '>=', now()->toDateString());
    }

    public function mapsLink(): string
    {
        return $this->maps_url
            ?? 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($this->location);
    }
}
