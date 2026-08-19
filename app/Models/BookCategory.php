<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BookCategory extends Model
{
    use HasFactory;

    protected $fillable = [
    	'wordpress_category_id',
        'name',
        'slug',
    	'status',
    ];

    public function books()
    {
        return $this->hasMany(Book::class);
    }
}