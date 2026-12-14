<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class MigrateOpenCart extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:migrate-opencart';

    /**
     * The description of the console command.
     *
     * @var string
     */
    protected $description = 'Migrate data from legacy OpenCart database tables (oc_ prefixed)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🚀 Запуск миграции данных из OpenCart...');

        // Clear existing tables
        $this->info('--- Очистка существующих таблиц Laravel... ---');
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('categories')->truncate();
        DB::table('products')->truncate();
        DB::table('users')->truncate();
        DB::table('reviews')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        $this->info('✅ Таблицы очищены.');

        // 1. Migrate Categories
        $this->info('--- Импорт категорий... ---');
        $ocCategories = DB::table('oc_category')
            ->join('oc_category_description', 'oc_category.category_id', '=', 'oc_category_description.category_id')
            ->where('oc_category_description.language_id', 1)
            ->select('oc_category.*', 'oc_category_description.name', 'oc_category_description.description')
            ->get();

        $bar = $this->output->createProgressBar(count($ocCategories));
        $bar->start();

        foreach ($ocCategories as $cat) {
            $slug = Str::slug($cat->name) ?: 'cat-' . $cat->category_id;
            
            // Check if slug is used by ANOTHER category ID
            $duplicateExists = DB::table('categories')
                ->where('slug', $slug)
                ->where('id', '!=', $cat->category_id)
                ->exists();
            if ($duplicateExists) {
                $slug = $slug . '-' . $cat->category_id;
            }

            DB::table('categories')->updateOrInsert(
                ['id' => $cat->category_id],
                [
                    'parent_id' => $cat->parent_id ?: null,
                    'name' => $cat->name,
                    'slug' => $slug,
                    'sort_order' => $cat->sort_order,
                    'description' => $cat->description ? trim(strip_tags(html_entity_decode($cat->description, ENT_QUOTES, 'UTF-8'))) : null,
                    'image' => $cat->image ? '/image/' . $cat->image : null,
                    'is_active' => (bool)$cat->status,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
            $bar->advance();
        }
        $bar->finish();
        $this->info("\n✅ Категории успешно импортированы.");

        // 2. Migrate Products
        $this->info('--- Импорт товаров... ---');
        $ocProducts = DB::table('oc_product')
            ->join('oc_product_description', 'oc_product.product_id', '=', 'oc_product_description.product_id')
            ->leftJoin('oc_manufacturer', 'oc_product.manufacturer_id', '=', 'oc_manufacturer.manufacturer_id')
            ->where('oc_product_description.language_id', 1)
            ->select('oc_product.*', 'oc_product_description.name', 'oc_product_description.description', 'oc_manufacturer.name as manufacturer_name')
            ->get();

        // Build category priority map to find the best catalog subcategory for each product
        $categoriesList = DB::table('categories')->get();
        $mainRoots = [120, 121, 122, 124, 210]; // Face, Body, Hair, Makeup, Men
        $categoryPriorities = [];

        foreach ($categoriesList as $cat) {
            $depth = 0;
            $isMain = in_array($cat->id, $mainRoots);
            $curr = $cat;

            while ($curr && $curr->parent_id !== null) {
                $depth++;
                $parent = $categoriesList->firstWhere('id', $curr->parent_id);
                if (!$parent || $parent->id == $curr->id) {
                    break;
                }
                if (in_array($parent->id, $mainRoots)) {
                    $isMain = true;
                }
                $curr = $parent;
            }

            // Main categories get 100 points boost + depth nesting
            $categoryPriorities[$cat->id] = ($isMain ? 100 : 0) + $depth;
        }

        $bar = $this->output->createProgressBar(count($ocProducts));
        $bar->start();

        foreach ($ocProducts as $p) {
            // Get all Category IDs linked to this product in OpenCart
            $ocCatIds = DB::table('oc_product_to_category')
                ->where('product_id', $p->product_id)
                ->pluck('category_id')
                ->toArray();

            $categoryId = null;
            $maxPriority = -1;

            foreach ($ocCatIds as $ocCatId) {
                // Ensure the category actually exists in our categories table
                $exists = $categoriesList->contains('id', $ocCatId);
                if ($exists) {
                    $priority = $categoryPriorities[$ocCatId] ?? 0;
                    if ($priority > $maxPriority || ($priority == $maxPriority && $ocCatId > $categoryId)) {
                        $maxPriority = $priority;
                        $categoryId = $ocCatId;
                    }
                }
            }

            // Assign default category if null
            if (!$categoryId) {
                $firstCat = $categoriesList->first();
                $categoryId = $firstCat ? $firstCat->id : 1;
            }

            // Get active special price (discount) if any
            $special = DB::table('oc_product_special')
                ->where('product_id', $p->product_id)
                ->where(function ($q) {
                    $q->where('date_start', '0000-00-00')
                      ->orWhere('date_start', '<=', now()->toDateString());
                })
                ->where(function ($q) {
                    $q->where('date_end', '0000-00-00')
                      ->orWhere('date_end', '>=', now()->toDateString());
                })
                ->orderBy('priority')
                ->first();

            $price = (float)$p->price;
            $priceOld = null;

            if ($special) {
                $priceOld = $price;
                $price = (float)$special->price;
            }

            // Create unique slug
            $slugBase = Str::slug($p->name);
            $slug = $slugBase . '-' . $p->product_id;

            // Format SKU cleanly
            $sku = trim($p->sku);
            if ($sku === '') {
                $sku = null;
            }

            if ($sku !== null) {
                $skuExists = DB::table('products')
                    ->where('sku', $sku)
                    ->where('id', '!=', $p->product_id)
                    ->exists();
                if ($skuExists) {
                    $sku = $sku . '-' . $p->product_id;
                }
            }

            DB::table('products')->updateOrInsert(
                ['id' => $p->product_id],
                [
                    'category_id' => $categoryId,
                    'name' => $p->name,
                    'slug' => $slug,
                    'brand' => $p->manufacturer_name ?: 'KADIS',
                    'description' => $p->description ? trim(strip_tags(html_entity_decode($p->description, ENT_QUOTES, 'UTF-8'))) : null,
                    'ingredients' => null,
                    'price' => $price,
                    'price_old' => $priceOld,
                    'stock' => $p->quantity,
                    'sku' => $sku,
                    'badge' => $priceOld ? 'Скидка' : null,
                    'volume_ml' => null,
                    'weight_g' => (float)$p->weight > 0 ? (float)$p->weight : null,
                    'image' => $p->image ? '/image/' . $p->image : null,
                    'is_featured' => false,
                    'is_active' => (bool)$p->status,
                    'rating' => 5.0,
                    'reviews_count' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
            $bar->advance();
        }
        $bar->finish();
        $this->info("\n✅ Товары успешно импортированы.");

        // 3. Migrate Customers
        $this->info('--- Импорт клиентов... ---');
        $ocCustomers = DB::table('oc_customer')->get();

        $bar = $this->output->createProgressBar(count($ocCustomers));
        $bar->start();

        foreach ($ocCustomers as $c) {
            // Protect local admin user
            if ($c->email === 'admin@kadis.by') {
                continue;
            }

            DB::table('users')->updateOrInsert(
                ['email' => $c->email],
                [
                    'name' => trim($c->firstname . ' ' . $c->lastname) ?: 'Покупатель',
                    'phone' => $c->telephone ?: '',
                    'password' => $c->password ?: Hash::make(Str::random(16)), // Keep hash or set random
                    'salt' => $c->salt ?: null,
                    'loyalty_tier' => 'bronze',
                    'loyalty_points' => 0,
                    'total_spent' => 0,
                    'is_active' => (bool)$c->status,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
            $bar->advance();
        }
        $bar->finish();
        $this->info("\n✅ Клиенты успешно импортированы.");

        // 4. Migrate Reviews
        $this->info('--- Импорт отзывов... ---');
        $ocReviews = DB::table('oc_review')->get();

        $bar = $this->output->createProgressBar(count($ocReviews));
        $bar->start();

        foreach ($ocReviews as $r) {
            $createdAt = $r->date_added;
            $updatedAt = $r->date_modified;

            if (!$createdAt || str_starts_with($createdAt, '0000-00-00')) {
                $createdAt = now();
            }
            if (!$updatedAt || str_starts_with($updatedAt, '0000-00-00')) {
                $updatedAt = $createdAt;
            }

            DB::table('reviews')->updateOrInsert(
                ['id' => $r->review_id],
                [
                    'product_id' => $r->product_id,
                    'author_name' => $r->author ?: 'Аноним',
                    'author_city' => 'Минск',
                    'text' => $r->text,
                    'rating' => $r->rating,
                    'is_approved' => (bool)$r->status,
                    'created_at' => $createdAt,
                    'updated_at' => $updatedAt,
                ]
            );
            $bar->advance();
        }
        $bar->finish();
        $this->info("\n✅ Отзывы успешно импортированы.");

        // 5. Recalculate Product Ratings & Reviews Count
        $this->info('--- Пересчет оценок товаров... ---');
        $products = DB::table('products')->get();
        foreach ($products as $product) {
            $reviews = DB::table('reviews')
                ->where('product_id', $product->id)
                ->where('is_approved', true)
                ->get();
            if ($reviews->count() > 0) {
                $avgRating = round($reviews->avg('rating'), 1);
                $reviewsCount = $reviews->count();
                DB::table('products')
                    ->where('id', $product->id)
                    ->update([
                        'rating' => $avgRating,
                        'reviews_count' => $reviewsCount
                    ]);
            }
        }
        $this->info('✅ Оценки успешно обновлены.');

        // 6. Feature top 8 products for homepage
        $this->info('--- Активация 8 товаров для главной страницы... ---');
        DB::table('products')
            ->where('is_active', true)
            ->limit(8)
            ->update(['is_featured' => true]);
        $this->info('✅ Товары для главной страницы активированы.');

        // 7. Create Admin User
        $this->info('--- Создание учетной записи администратора... ---');
        DB::table('admins')->updateOrInsert(
            ['email' => 'admin@kadis.by'],
            [
                'name' => 'Администратор KADIS',
                'password' => Hash::make('admin123'),
                'role' => 'superadmin',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
        $this->info('✅ Администратор admin@kadis.by / admin123 готов в таблице admins.');

        $this->info('🎉 Все данные успешно перенесены из OpenCart в Laravel!');
    }
}
