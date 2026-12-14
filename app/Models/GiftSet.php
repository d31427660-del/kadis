<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GiftSet extends Model
{
    protected $table = 'gift_sets';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'items_list',
        'price',
        'price_old',
        'image',
        'ribbon_text',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'price' => 'float',
        'price_old' => 'float',
    ];
}
