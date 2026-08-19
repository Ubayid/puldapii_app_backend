<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PosterTemplate extends Model
{
    protected $table = 'poster_templates';

    protected $fillable = [
        'title',
        'image_url',
        'is_banner',
        'banner_order',
        'is_featured',
        'status',
    ];

    protected $casts = [
        'is_banner' => 'boolean',
        'banner_order' => 'integer',
        'is_featured' => 'boolean',
    ];

    public function categories()
    {
        return $this->belongsToMany(
            PosterCategory::class,
            'poster_template_category',
            'poster_template_id',
            'poster_category_id'
        );
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeBanner($query)
    {
        return $query->where('is_banner', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
}
