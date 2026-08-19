<?php

namespace App\Models;

use App\Models\BookRecipientApplication;
use App\Models\BookTaawun;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_category_id',
        'title',
        'slug',
        'author',
        'cover_image',
        'total_pages',
        'print_cost',
        'target_quantity',
        'collected_quantity',
        'description',
        'benefits',
        'status',
        'is_featured',
        'sort_order',
    ];

    protected $casts = [
        'benefits' => 'array',
        'is_featured' => 'boolean',
        'total_pages' => 'integer',
        'print_cost' => 'integer',
        'target_quantity' => 'integer',
        'collected_quantity' => 'integer',
        'sort_order' => 'integer',
    ];

	public function recipientApplications()
	{
    	return $this->hasMany(BookRecipientApplication::class);
	}

    public function category()
    {
        return $this->belongsTo(BookCategory::class, 'book_category_id');
    }

    public function previewImages()
    {
        return $this->hasMany(BookPreviewImage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function getCoverImageUrlAttribute()
    {
        if (!$this->cover_image) {
            return null;
        }

        return url('/files/' . $this->cover_image);
    }

    public function getProgressAttribute()
    {
        if ($this->target_quantity <= 0) {
            return 0;
        }

        return round(($this->collected_quantity / $this->target_quantity) * 100);
    }

public function taawuns()
{
    return $this->hasMany(BookTaawun::class);
}
}