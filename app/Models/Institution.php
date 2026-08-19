<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Institution extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'logo',
        'cover_image',
        'institution_type',
        'sector',
        'province',
        'city',
        'address',
        'joined_year',
        'description',
        'status',
        'verification_status',
        'whatsapp',
        'email',
        'website',
        'location_url',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'joined_year' => 'integer',
    ];

    protected $appends = [
        'logo_url',
        'cover_image_url',
    ];

    public function programs()
    {
        return $this->hasMany(InstitutionProgram::class)
            ->orderBy('sort_order');
    }

    public function activePrograms()
    {
        return $this->hasMany(InstitutionProgram::class)
            ->where('is_active', true)
            ->orderBy('sort_order');
    }

    public function galleries()
    {
        return $this->hasMany(InstitutionGallery::class)
            ->orderBy('sort_order');
    }

    public function activeGalleries()
    {
        return $this->hasMany(InstitutionGallery::class)
            ->where('is_active', true)
            ->orderBy('sort_order');
    }

    public function getLogoUrlAttribute()
    {
        return $this->logo
            ? Storage::url($this->logo)
            : null;
    }

    public function getCoverImageUrlAttribute()
    {
        return $this->cover_image
            ? Storage::url($this->cover_image)
            : null;
    }
}