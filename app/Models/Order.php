<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'user_id',
        'status',
        'payment_method',
        'payment_status',
        'delivery_method',
        'customer_name',
        'customer_email',
        'customer_phone',
        'city',
        'address',
        'zip',
        'subtotal',
        'shipping',
        'discount',
        'total',
        'promo_code',
        'points_spent',
        'points_earned',
        'comment',
        'admin_note',
    ];

    protected $casts = [
        'subtotal' => 'float',
        'shipping' => 'float',
        'discount' => 'float',
        'total' => 'float',
        'points_spent' => 'integer',
        'points_earned' => 'integer',
    ];

    public const STATUS_LABELS = [
        'pending' => 'Ожидает',
        'confirmed' => 'Подтверждён',
        'processing' => 'В обработке',
        'shipped' => 'Отправлен',
        'delivered' => 'Доставлен',
        'cancelled' => 'Отменён',
        'refunded' => 'Возврат',
    ];

    public const ALLOWED_TRANSITIONS = [
        'pending' => ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'],
        'confirmed' => ['confirmed', 'processing', 'shipped', 'delivered', 'cancelled'],
        'processing' => ['processing', 'shipped', 'delivered', 'cancelled'],
        'shipped' => ['shipped', 'delivered', 'cancelled', 'refunded'],
        'delivered' => ['delivered', 'refunded'],
        'cancelled' => ['cancelled', 'pending', 'confirmed'],
        'refunded' => ['refunded'],
    ];

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function canTransitionTo(string $newStatus): bool
    {
        $allowed = self::ALLOWED_TRANSITIONS[$this->status] ?? array_keys(self::STATUS_LABELS);
        return in_array($newStatus, $allowed, true);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function loyaltyTransactions()
    {
        return $this->hasMany(LoyaltyTransaction::class);
    }
}
