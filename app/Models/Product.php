<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';

    protected $fillable = [
    'name',
    'description',
    'price',
    'image',
    'badge',
    'category',
    'stock',
    'stock_status',
    'condition',
    'shipping_area',
    'payment_method',
    'advantages',
    'whatsapp',
    'email',
    'service_hours',
    'is_active',
];

protected $casts = [
    'advantages' => 'array',
    'is_active' => 'boolean',
];
}
