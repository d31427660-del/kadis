<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'order_id',
        'product_id',
        'gift_set_id',
        'name',
        'brand',
        'price',
        'qty',
        'total',
    ];

    protected $casts = [
        'price' => 'float',
        'qty' => 'integer',
        'total' => 'float',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function giftSet()
    {
        return $this->belongsTo(GiftSet::class);
    }
}
