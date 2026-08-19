<?php

namespace App\Models;

use App\Models\DakwahTag;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Dakwah extends Model
{
    protected $table = 'dakwah';

    protected $fillable = [
        'ustadz_code',
        'title',
        'description',
        'date',
        'islamic_date',
        'time',
        'location',

        // Google Maps fields
        'location_lat',
        'location_lng',
        'place_id',
        'location_address', // kalau kamu jadi pakai kolom opsional ini
    ];

    protected $casts = [
        'date' => 'date:Y-m-d',
        'location_lat' => 'decimal:7',
        'location_lng' => 'decimal:7',
    ];

    public function ustadz(): BelongsTo
    {
        return $this->belongsTo(Ustadz::class, 'ustadz_code', 'code');
    }

    /**
     * Helper: cek apakah sudah punya koordinat
     */
    public function hasCoordinates(): bool
    {
        return !is_null($this->location_lat) && !is_null($this->location_lng);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(DakwahTag::class, 'dakwah_tags_pivot', 'dakwah_id', 'tag_id');
    }

    // Filter tags: ?tags=gratis,putri,online&tags_match=all|any
    public function scopeFilterTags($query, ?string $tagsCsv, string $match = 'any')
    {
        if (!$tagsCsv) return $query;

        $slugs = collect(explode(',', $tagsCsv))
            ->map(fn($s) => trim($s))
            ->filter()
            ->values()
            ->all();

        if (!$slugs) return $query;

        if ($match === 'all') {
            // harus punya semua tag
            foreach ($slugs as $slug) {
                $query->whereHas('tags', fn($tq) => $tq->where('slug', $slug));
            }
            return $query;
        }

        // default any: punya salah satu tag
        return $query->whereHas('tags', fn($tq) => $tq->whereIn('slug', $slugs));
    }

    /**
     * Helper: format untuk dipakai di map/front-end
     */
    public function getCoordinatesAttribute(): ?array
    {
        if (!$this->hasCoordinates()) return null;

        return [
            'lat' => (float) $this->location_lat,
            'lng' => (float) $this->location_lng,
        ];
    }

    public function getMapsUrlAttribute()
    {
        $address = trim($this->location_address ?? '');

        if (!empty($this->location_lat) && !empty($this->location_lng)) {
            return 'https://www.google.com/maps?q=' . urlencode($this->location_lat . ',' . $this->location_lng);
        }

        if ($address !== '') {
            return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($address);
        }

        return null;
    }
}