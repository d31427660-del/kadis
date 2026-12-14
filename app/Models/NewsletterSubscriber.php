<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsletterSubscriber extends Model
{
    protected $table = 'newsletter_subscribers';

    protected $fillable = [
        'email',
        'promo_sent',
        'is_active',
        'source',
    ];

    protected $casts = [
        'promo_sent' => 'boolean',
        'is_active' => 'boolean',
    ];
}
