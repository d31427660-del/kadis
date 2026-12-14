<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'salt',
        'google_id',
        'loyalty_tier',
        'loyalty_points',
        'total_spent',
        'is_active',
        'email_verified',
        'verify_token',
        'reset_token',
        'reset_expires',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified' => 'boolean',
            'is_active' => 'boolean',
            'reset_expires' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function wishlist()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function quizResults()
    {
        return $this->hasMany(QuizResult::class);
    }

    public function loyaltyTransactions()
    {
        return $this->hasMany(LoyaltyTransaction::class);
    }

    /**
     * Recalculate loyalty tier and points.
     */
    public function updateLoyaltyStatus()
    {
        $this->total_spent = (float) $this->orders()->whereNotIn('status', ['cancelled'])->sum('total');
        
        // Tier rules:
        // Bronze: < 300
        // Silver: 300 - 799.99
        // Gold: 800 - 1999.99
        // Platinum: >= 2000
        if ($this->total_spent >= 2000) {
            $this->loyalty_tier = 'platinum';
        } elseif ($this->total_spent >= 800) {
            $this->loyalty_tier = 'gold';
        } elseif ($this->total_spent >= 300) {
            $this->loyalty_tier = 'silver';
        } else {
            $this->loyalty_tier = 'bronze';
        }

        $this->save();
    }
}
