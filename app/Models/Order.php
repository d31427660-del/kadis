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
        'delivered' => 'Завершён',
        'refunded' => 'Возврат',
    ];

    public const ALL_STATUS_LABELS = [
        'pending' => 'Завершён',
        'confirmed' => 'Завершён',
        'processing' => 'Завершён',
        'shipped' => 'Завершён',
        'delivered' => 'Завершён',
        'cancelled' => 'Возврат',
        'refunded' => 'Возврат',
    ];

    public const ALLOWED_TRANSITIONS = [
        'pending' => ['delivered', 'refunded'],
        'confirmed' => ['delivered', 'refunded'],
        'processing' => ['delivered', 'refunded'],
        'shipped' => ['delivered', 'refunded'],
        'delivered' => ['delivered', 'refunded'],
        'cancelled' => ['delivered', 'refunded'],
        'refunded' => ['refunded'],
    ];

    public function getStatusLabelAttribute(): string
    {
        return self::ALL_STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function canTransitionTo(string $newStatus): bool
    {
        $allowed = self::ALLOWED_TRANSITIONS[$this->status] ?? ['delivered', 'refunded'];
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
