<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroBanner extends Model
{
    protected $fillable = [
        'title',
        'subtitle',
        'button_text',
        'button_url',
        'note',
        'image',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public static function defaultSlides(): array
    {
        return [
            [
                'title' => 'НОВАЯ КОЛЛЕКЦИЯ',
                'subtitle' => 'КРАСОТА РОЖДАЕТСЯ ИЗНУТРИ — НАТУРАЛЬНЫЙ ПРЕМИАЛЬНЫЙ УХОД ДЛЯ СИЯНИЯ ВАШЕЙ КОЖИ',
                'button_text' => 'Купить',
                'button_url' => '#products',
                'note' => 'Без парабенов и силиконов',
                'image' => 'image/banners/hero-skincare.jpg',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'ХИТЫ ПРОДАЖ',
                'subtitle' => 'MUST-HAVE СРЕДСТВА ДЛЯ ЕЖЕДНЕВНОГО УХОДА, ПРОВЕРЕННЫЕ ТЫСЯЧАМИ КЛИЕНТОВ',
                'button_text' => 'Купить',
                'button_url' => '/catalog?badge=' . urlencode('Хит'),
                'note' => 'Оригинальная продукция с доставкой по Беларуси',
                'image' => 'image/banners/hero-bestsellers.jpg',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'СЕРТИФИКАТЫ',
                'subtitle' => 'ИДЕАЛЬНЫЙ ПОДАРОК — СВОБОДА ВЫБОРА ПРОФЕССИОНАЛЬНОЙ КОСМЕТИКИ KADIS',
                'button_text' => 'Выбрать',
                'button_url' => '/certificates',
                'note' => 'Физическая подарочная карта от 50 до 300 р.',
                'image' => 'image/banners/hero-gifts.jpg',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];
    }

    public static function ensureDefaultsSeeded(): void
    {
        if (static::count() === 0) {
            foreach (static::defaultSlides() as $slide) {
                static::create($slide);
            }
        }
    }
}
