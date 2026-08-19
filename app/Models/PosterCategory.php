<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PosterCategory extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'wordpress_category_id',
        'status',
    ];

    protected $casts = [
        'wordpress_category_id' => 'integer',
    ];

    public function posterTemplates()
    {
        return $this->belongsToMany(
            PosterTemplate::class,
            'poster_template_category',
            'poster_category_id',
            'poster_template_id'
        );
    }
}
