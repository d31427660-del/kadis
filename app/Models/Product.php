<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'brand',
        'description',
        'ingredients',
        'price',
        'price_old',
        'stock',
        'sku',
        'image',
        'images',
        'badge',
        'is_featured',
        'is_active',
        'rating',
        'reviews_count',
        'weight_g',
        'volume_ml',
    ];

    protected $casts = [
        'images' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'price' => 'float',
        'price_old' => 'float',
        'rating' => 'float',
        'stock' => 'integer',
        'reviews_count' => 'integer',
        'weight_g' => 'integer',
        'volume_ml' => 'integer',
    ];

    public function getNameAttribute($value): ?string
    {
        return $value === null ? null : html_entity_decode((string)$value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    public function getBrandAttribute($value): ?string
    {
        return $value === null ? null : html_entity_decode((string)$value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    public function getDescriptionAttribute($value): ?string
    {
        if ($value === null) {
            return null;
        }
        $decoded = html_entity_decode((string)$value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return str_replace(["\xc2\xa0", '&nbsp;'], ' ', $decoded);
    }

    public function getIngredientsAttribute($value): ?string
    {
        if ($value === null) {
            return null;
        }
        $decoded = html_entity_decode((string)$value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return str_replace(["\xc2\xa0", '&nbsp;'], ' ', $decoded);
    }

    public function scopeAvailable($query)
    {
        return $query->where('is_active', true)->where('stock', '>', 0);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class)->where('is_approved', true);
    }

    public function allReviews()
    {
        return $this->hasMany(Review::class);
    }
}
