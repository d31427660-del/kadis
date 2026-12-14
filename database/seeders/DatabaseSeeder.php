<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Categories
        $categories = [
            ['id' => 1, 'name' => 'Уход за лицом', 'slug' => 'face', 'description' => 'Сыворотки, кремы, тоники и маски для лица', 'sort_order' => 1, 'is_active' => 1],
            ['id' => 2, 'name' => 'Уход за телом', 'slug' => 'body', 'description' => 'Масла, скрабы и лосьоны для тела', 'sort_order' => 2, 'is_active' => 1],
            ['id' => 3, 'name' => 'Декоративная косметика', 'slug' => 'makeup', 'description' => 'Тональные средства, помады, тени', 'sort_order' => 3, 'is_active' => 1],
            ['id' => 4, 'name' => 'Уход за волосами', 'slug' => 'hair', 'description' => 'Шампуни, маски и масла для волос', 'sort_order' => 4, 'is_active' => 1],
            ['id' => 5, 'name' => 'Подарочные наборы', 'slug' => 'gift-sets', 'description' => 'Готовые наборы для подарка', 'sort_order' => 5, 'is_active' => 1],
        ];
        DB::table('categories')->insert($categories);

        // 2. Products
        $products = [
            [
                'category_id' => 1,
                'name' => 'Восстанавливающая сыворотка с гиалуроном',
                'slug' => 'serum-hyaluron',
                'brand' => 'Kadis Paris',
                'description' => 'Интенсивно увлажняет и восстанавливает кожу. Гиалуроновая кислота трёх молекулярных весов проникает на разные уровни кожи.',
                'price' => 89.90,
                'price_old' => 119.00,
                'stock' => 45,
                'sku' => 'KDS-001',
                'badge' => 'Хит',
                'is_featured' => 1,
                'rating' => 4.90,
                'reviews_count' => 127,
                'volume_ml' => 30,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'category_id' => 1,
                'name' => 'Ночной крем «Бархатная роза»',
                'slug' => 'night-cream-rose',
                'brand' => 'Kadis',
                'description' => 'Насыщенный ночной крем с экстрактом дамасской розы и пептидами. Восстанавливает кожу во время сна.',
                'price' => 67.50,
                'price_old' => null,
                'stock' => 38,
                'sku' => 'KDS-002',
                'badge' => null,
                'is_featured' => 1,
                'rating' => 5.00,
                'reviews_count' => 89,
                'volume_ml' => 50,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'category_id' => 2,
                'name' => 'Масло для тела с арганом и ванилью',
                'slug' => 'body-oil-argan',
                'brand' => 'Kadis Gold',
                'description' => 'Роскошное масло для тела на основе арганового масла с нотами ванили. Питает и придаёт коже сияние.',
                'price' => 54.90,
                'price_old' => null,
                'stock' => 60,
                'sku' => 'KDS-003',
                'badge' => 'New',
                'is_featured' => 1,
                'rating' => 4.70,
                'reviews_count' => 54,
                'volume_ml' => 100,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'category_id' => 1,
                'name' => 'Тонер с экстрактом берёзы',
                'slug' => 'toner-birch',
                'brand' => 'Kadis Bio',
                'description' => 'Освежающий тонер с берёзовым соком и ниацинамидом. Выравнивает тон и сужает поры.',
                'price' => 43.00,
                'price_old' => 55.00,
                'stock' => 72,
                'sku' => 'KDS-004',
                'badge' => null,
                'is_featured' => 1,
                'rating' => 5.00,
                'reviews_count' => 203,
                'volume_ml' => 150,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'category_id' => 1,
                'name' => 'Дневной крем SPF 30',
                'slug' => 'day-cream-spf30',
                'brand' => 'Kadis Paris',
                'description' => 'Лёгкий дневной крем с защитой SPF 30. Увлажняет и защищает от УФ-излучения.',
                'price' => 75.00,
                'price_old' => null,
                'stock' => 55,
                'sku' => 'KDS-005',
                'badge' => null,
                'is_featured' => 0,
                'rating' => 4.80,
                'reviews_count' => 67,
                'volume_ml' => 50,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'category_id' => 1,
                'name' => 'Маска «Белая глина»',
                'slug' => 'mask-white-clay',
                'brand' => 'Kadis Bio',
                'description' => 'Очищающая маска с белой глиной и экстрактом зелёного чая. Сужает поры и матирует кожу.',
                'price' => 38.50,
                'price_old' => 48.00,
                'stock' => 90,
                'sku' => 'KDS-006',
                'badge' => null,
                'is_featured' => 0,
                'rating' => 4.60,
                'reviews_count' => 41,
                'volume_ml' => 75,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'category_id' => 2,
                'name' => 'Скраб для тела «Кофе и ваниль»',
                'slug' => 'body-scrub-coffee',
                'brand' => 'Kadis Gold',
                'description' => 'Ароматный скраб с кофейной гущей и маслом ши. Мягко отшелушивает и питает кожу.',
                'price' => 49.90,
                'price_old' => null,
                'stock' => 35,
                'sku' => 'KDS-007',
                'badge' => null,
                'is_featured' => 0,
                'rating' => 4.90,
                'reviews_count' => 88,
                'volume_ml' => 200,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'category_id' => 4,
                'name' => 'Маска для волос «Кератин»',
                'slug' => 'hair-mask-keratin',
                'brand' => 'Kadis',
                'description' => 'Восстанавливающая маска с кератином и аргановым маслом. Разглаживает и укрепляет волосы.',
                'price' => 55.00,
                'price_old' => 70.00,
                'stock' => 28,
                'sku' => 'KDS-008',
                'badge' => null,
                'is_featured' => 0,
                'rating' => 4.70,
                'reviews_count' => 33,
                'volume_ml' => 200,
                'created_at' => now(),
                'updated_at' => now()
            ],
        ];
        DB::table('products')->insert($products);

        // 3. Gift Sets
        $giftSets = [
            [
                'name' => 'Набор «Романтический вечер»',
                'slug' => 'romantic-evening',
                'description' => 'Идеальный подарок для неё',
                'items_list' => 'Сыворотка с гиалуроном · Ночной крем · Масло для тела · Открытка',
                'price' => 149.90,
                'price_old' => 189.00,
                'ribbon_text' => 'Хит продаж',
                'sort_order' => 1,
                'created_at' => now()
            ],
            [
                'name' => 'Набор «Золотой уход»',
                'slug' => 'golden-care',
                'description' => 'Роскошный уход для лица и тела',
                'items_list' => 'Масло арган · Крем SPF 30 · Тонер берёза · Скраб кофе',
                'price' => 189.00,
                'price_old' => 240.00,
                'ribbon_text' => 'Премиум',
                'sort_order' => 2,
                'created_at' => now()
            ],
            [
                'name' => 'Набор «СПА дома»',
                'slug' => 'spa-home',
                'description' => 'Полный ритуал ухода за телом',
                'items_list' => 'Скраб · Масло для тела · Маска для лица · Соль для ванны',
                'price' => 125.50,
                'price_old' => 160.00,
                'ribbon_text' => 'Популярный',
                'sort_order' => 3,
                'created_at' => now()
            ],
            [
                'name' => 'Набор «Эко-лаборатория»',
                'slug' => 'eco-lab',
                'description' => 'Натуральный уход без компромиссов',
                'items_list' => 'Тонер · Маска глина · Сыворотка · Крем ночной',
                'price' => 98.00,
                'price_old' => 125.00,
                'ribbon_text' => 'Eco',
                'sort_order' => 4,
                'created_at' => now()
            ],
            [
                'name' => 'Набор «С любовью к маме»',
                'slug' => 'love-for-mom',
                'description' => 'Особенный подарок для мамы',
                'items_list' => 'Крем · Масло · Тонер · Маска · Открытка ручной работы',
                'price' => 215.00,
                'price_old' => 270.00,
                'ribbon_text' => 'Лимитед',
                'sort_order' => 5,
                'created_at' => now()
            ],
        ];
        DB::table('gift_sets')->insert($giftSets);

        // 4. Promo Codes
        $promoCodes = [
            ['code' => 'LUMIERE10', 'discount_type' => 'percent', 'discount_value' => 10.00, 'min_order' => 0.00, 'max_uses' => null, 'created_at' => now()],
            ['code' => 'WELCOME15', 'discount_type' => 'percent', 'discount_value' => 15.00, 'min_order' => 50.00, 'max_uses' => 500, 'created_at' => now()],
            ['code' => 'BEAUTY20', 'discount_type' => 'percent', 'discount_value' => 20.00, 'min_order' => 100.00, 'max_uses' => 200, 'created_at' => now()],
            ['code' => 'KADIS5', 'discount_type' => 'fixed', 'discount_value' => 5.00, 'min_order' => 30.00, 'max_uses' => null, 'created_at' => now()],
            ['code' => 'NEWCLIENT10', 'discount_type' => 'percent', 'discount_value' => 10.00, 'min_order' => 0.00, 'max_uses' => 1000, 'created_at' => now()],
        ];
        DB::table('promo_codes')->insert($promoCodes);

        // 5. Admin account (password: admin123)
        DB::table('admins')->insert([
            'name' => 'Администратор',
            'email' => 'admin@kadis.by',
            'password' => Hash::make('admin123'),
            'role' => 'superadmin',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // 6. Blog Posts
        $blogPosts = [
            [
                'title' => 'Утренний ритуал за 10 минут: как получить сияние без макияжа',
                'slug' => 'morning-ritual-10-min',
                'category' => 'Уход за кожей',
                'excerpt' => 'Простые шаги для сияющей кожи каждое утро без тонального крема.',
                'content' => '<p>Правильный утренний уход — это основа красивой кожи...</p>',
                'read_time' => 5,
                'is_featured' => 1,
                'is_published' => 1,
                'published_at' => '2025-05-14 09:00:00',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'Гиалуроновая кислота: что нужно знать перед покупкой',
                'slug' => 'hyaluronic-acid-guide',
                'category' => 'Ингредиенты',
                'excerpt' => 'Разбираемся в видах гиалуроновой кислоты и как выбрать правильный продукт.',
                'content' => '<p>Гиалуроновая кислота — один из самых популярных ингредиентов...</p>',
                'read_time' => 4,
                'is_featured' => 0,
                'is_published' => 1,
                'published_at' => '2025-05-10 10:00:00',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'Почему натуральная косметика — это не просто тренд',
                'slug' => 'natural-cosmetics-why',
                'category' => 'Эко-красота',
                'excerpt' => 'Натуральные ингредиенты работают в гармонии с кожей — объясняем почему.',
                'content' => '<p>Мода на натуральную косметику появилась не случайно...</p>',
                'read_time' => 6,
                'is_featured' => 0,
                'is_published' => 1,
                'published_at' => '2025-05-07 11:00:00',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'SPF круглый год: почему это важно даже зимой в Беларуси',
                'slug' => 'spf-year-round',
                'category' => 'Советы',
                'excerpt' => 'УФ-излучение присутствует даже в пасмурные зимние дни.',
                'content' => '<p>Многие думают, что SPF нужен только летом...</p>',
                'read_time' => 3,
                'is_featured' => 0,
                'is_published' => 1,
                'published_at' => '2025-05-03 09:00:00',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'Топ-5 средств для восстановления кожи после зимы',
                'slug' => 'top5-spring-skincare',
                'category' => 'Рейтинг',
                'excerpt' => 'Весенний уход: что добавить в рутину после холодного сезона.',
                'content' => '<p>Зима испытывает кожу на прочность...</p>',
                'read_time' => 5,
                'is_featured' => 0,
                'is_published' => 1,
                'published_at' => '2025-04-29 10:00:00',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ];
        DB::table('blog_posts')->insert($blogPosts);
    }
}
