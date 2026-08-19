<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BookPreviewImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_id',
        'image',
        'title',
        'page_number',
        'sort_order',
    ];

    protected $casts = [
        'page_number' => 'integer',
        'sort_order' => 'integer',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function getImageUrlAttribute()
    {
        if (!$this->image) {
            return null;
        }

        return url('/files/' . $this->image);
    }
}