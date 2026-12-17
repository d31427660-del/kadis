<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\PromoCode;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class QaBugFixesTest extends TestCase
{
    use RefreshDatabase;

    private function createCategory(string $name = 'Уход за лицом', string $slug = 'uhod-za-licom'): Category
    {
        return Category::create([
            'name' => $name,
            'slug' => $slug,
            'sort_order' => 1,
            'is_active' => true,
        ]);
    }

    private function createAdmin(): Admin
    {
        return Admin::create([
            'name' => 'Admin QA',
            'email' => 'admin_qa@kadis.by',
            'password' => Hash::make('secret123'),
        ]);
    }

    public function test_unauthenticated_profile_redirects_to_relative_login(): void
    {
        $response = $this->get('/profile');
        $response->assertRedirect('/login');
    }

    public function test_cart_rejects_negative_and_zero_quantity(): void
    {
        $cat = $this->createCategory();
        $product = Product::create([
            'category_id' => $cat->id,
            'name' => 'Test Cream',
            'slug' => 'test-cream',
            'brand' => 'Skin&amp;Lab',
            'price' => 50,
            'stock' => 5,
            'is_active' => true,
        ]);

        $this->postJson('/api/cart/add', ['product_id' => $product->id, 'qty' => -2])
            ->assertStatus(422)
            ->assertJsonStructure(['error']);

        $this->postJson('/api/cart/add', ['product_id' => $product->id, 'qty' => 0])
            ->assertStatus(422);

        $this->postJson('/api/cart/add', ['product_id' => $product->id, 'qty' => 2])
            ->assertStatus(200)
            ->assertJsonPath('totals.count', 2);
    }

    public function test_checkout_rejects_invalid_phone_with_russian_validation_message(): void
    {
        $response = $this->postJson('/api/order/place', [
            'customer_name' => 'QA Test',
            'customer_email' => 'qa@example.com',
            'customer_phone' => 'abc',
            'payment_method' => 'cash',
            'delivery_method' => 'pickup',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['customer_phone']);

        $msg = $response->json('errors.customer_phone.0');
        $this->assertStringNotContainsString('validation.', $msg);
    }

    public function test_registration_returns_russian_validation_error_for_short_password(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'name' => 'QA User',
            'email' => 'qa_short@example.com',
            'password' => '123',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['password']);

        $msg = $response->json('errors.password.0');
        $this->assertStringNotContainsString('validation.', $msg);
    }

    public function test_password_recovery_routes_exist_and_work(): void
    {
        $this->get('/forgot-password')->assertStatus(200)->assertSee('Восстановление пароля');
        $this->get('/password/reset')->assertRedirect('/forgot-password');

        $this->post('/forgot-password', ['email' => 'nobody@example.com'])
            ->assertSessionHas('status');
    }

    public function test_custom_404_page_renders_with_storefront_layout(): void
    {
        $this->get('/definitely-nonexistent-page-xyz')
            ->assertStatus(404)
            ->assertSee('Страница не найдена')
            ->assertSee('KAD');
    }

    public function test_html_entities_decoded_on_product_and_category_typo_fixed(): void
    {
        $cat = $this->createCategory('Рекомандовано для мужчин', 'men');
        $product = Product::create([
            'category_id' => $cat->id,
            'name' => 'Allies of Skin Beta Glucan &amp; Resveratrol',
            'slug' => 'allies-beta',
            'brand' => 'Skin&amp;Lab',
            'description' => 'Увлажнение&nbsp;кожи',
            'price' => 120,
            'stock' => 4,
            'is_active' => true,
        ]);

        $this->assertSame('Рекомендовано для мужчин', $cat->name);
        $this->assertSame('Skin&Lab', $product->brand);
        $this->assertSame('Allies of Skin Beta Glucan & Resveratrol', $product->name);
        $this->assertSame('Увлажнение кожи', $product->description);
    }

    public function test_admin_blocks_delivered_to_cancelled_transition(): void
    {
        $admin = $this->createAdmin();
        $order = Order::create([
            'order_number' => 'KDS-TEST-DELIV',
            'status' => 'delivered',
            'payment_method' => 'cash',
            'payment_status' => 'paid',
            'delivery_method' => 'pickup',
            'customer_name' => 'Test',
            'customer_email' => 't@example.com',
            'customer_phone' => '+375291234567',
            'subtotal' => 100,
            'shipping' => 0,
            'discount' => 0,
            'total' => 100,
        ]);

        $this->actingAs($admin, 'admin')
            ->post('/admin/orders/' . $order->id . '/update', [
                'status' => 'cancelled',
                'admin_note' => 'attempt cancel',
            ])
            ->assertSessionHasErrors(['status']);

        $this->assertSame('delivered', $order->fresh()->status);
    }

    public function test_admin_promo_code_rejects_over_100_percent_and_past_date(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin, 'admin')
            ->post('/admin/promo-codes', [
                'code' => 'OVER150',
                'discount_type' => 'percent',
                'discount_value' => 150,
                'min_order' => 0,
                'expires_at' => '2020-01-01',
            ])
            ->assertSessionHasErrors(['discount_value', 'expires_at']);
    }

    public function test_admin_product_rejects_price_old_less_than_price(): void
    {
        $admin = $this->createAdmin();
        $cat = $this->createCategory();

        $this->actingAs($admin, 'admin')
            ->post('/admin/products', [
                'category_id' => $cat->id,
                'name' => 'Invalid Old Price Product',
                'price' => 100,
                'price_old' => 50,
                'stock' => 5,
            ])
            ->assertSessionHasErrors(['price_old']);
    }

    public function test_admin_brands_and_user_detail_routes_work(): void
    {
        $admin = $this->createAdmin();
        $user = User::create([
            'name' => 'Club Member',
            'email' => 'club@example.com',
            'password' => Hash::make('password123'),
            'loyalty_points' => 25,
            'loyalty_tier' => 'bronze',
        ]);

        $this->actingAs($admin, 'admin')
            ->get('/admin/brands')
            ->assertStatus(200)
            ->assertSee('Бренды каталога');

        $this->actingAs($admin, 'admin')
            ->get('/admin/users/' . $user->id)
            ->assertStatus(200)
            ->assertSee('Club Member');
    }

    public function test_admin_profile_password_change_and_quick_product_update(): void
    {
        $admin = $this->createAdmin();
        $cat = $this->createCategory();
        $product = Product::create([
            'category_id' => $cat->id,
            'name' => 'Quick Edit Serum',
            'slug' => 'quick-edit-serum',
            'price' => 45,
            'stock' => 10,
            'is_active' => true,
        ]);

        // Quick update price & stock
        $this->actingAs($admin, 'admin')
            ->patchJson("/admin/products/{$product->id}/quick-update", [
                'price' => 59.50,
                'price_old' => 75.00,
                'stock' => 3,
            ])
            ->assertStatus(200)
            ->assertJsonPath('stock', 3);

        $this->assertSame(59.5, (float)$product->fresh()->price);
        $this->assertSame(3, $product->fresh()->stock);

        // Password change requires valid current password
        $this->actingAs($admin, 'admin')
            ->post('/admin/profile/password', [
                'current_password' => 'wrong-pass',
                'password' => 'newsecret123',
                'password_confirmation' => 'newsecret123',
            ])
            ->assertSessionHasErrors(['current_password']);

        $this->actingAs($admin, 'admin')
            ->post('/admin/profile/password', [
                'current_password' => 'secret123',
                'password' => 'newsecret123',
                'password_confirmation' => 'newsecret123',
            ])
            ->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('newsecret123', $admin->fresh()->password));
    }

    public function test_admin_banners_settings_and_safe_category_delete(): void
    {
        $admin = $this->createAdmin();
        $emptyCat = $this->createCategory('Пустая категория', 'empty-cat');
        $usedCat = $this->createCategory('Категория с товаром', 'used-cat');
        Product::create([
            'category_id' => $usedCat->id,
            'name' => 'Item',
            'slug' => 'item',
            'price' => 10,
            'stock' => 1,
            'is_active' => true,
        ]);

        $this->actingAs($admin, 'admin')
            ->get('/admin/banners')
            ->assertStatus(200)
            ->assertSee('НОВАЯ КОЛЛЕКЦИЯ');

        $this->actingAs($admin, 'admin')
            ->post('/admin/settings', [
                'store_phone' => '+375 (29) 111-22-33',
                'store_address' => 'Минск, ул. Лобанка, 81',
                'store_email' => 'info@kadis.by',
                'store_hours' => '09:00 — 23:00',
                'shipping_courier' => '8.00',
                'shipping_belpost' => '6.00',
                'shipping_europost' => '5.00',
                'free_shipping_threshold' => '120.00',
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame('8.00', \App\Models\Setting::getValue('shipping_courier'));

        // Cannot delete category with products
        $this->actingAs($admin, 'admin')
            ->post("/admin/categories/{$usedCat->id}/delete")
            ->assertSessionHasErrors(['delete']);
        $this->assertNotNull(Category::find($usedCat->id));

        // Can delete empty category
        $this->actingAs($admin, 'admin')
            ->post("/admin/categories/{$emptyCat->id}/delete")
            ->assertSessionHasNoErrors();
        $this->assertNull(Category::find($emptyCat->id));
    }

    public function test_out_of_stock_products_are_hidden_from_storefront_but_direct_url_stays_open(): void
    {
        $cat = $this->createCategory('Уход за лицом', 'face-care');
        $inStock = Product::create([
            'category_id' => $cat->id,
            'name' => 'In Stock Cream',
            'slug' => 'in-stock-cream',
            'brand' => 'BrandAvailable',
            'price' => 40,
            'stock' => 5,
            'is_featured' => true,
            'is_active' => true,
        ]);
        $outOfStock = Product::create([
            'category_id' => $cat->id,
            'name' => 'Hidden Zero Stock Serum',
            'slug' => 'hidden-zero-stock-serum',
            'brand' => 'BrandZeroOnly',
            'price' => 60,
            'stock' => 0,
            'is_featured' => true,
            'is_active' => true,
        ]);

        // Hidden on home, catalog, search, and sitemap
        $this->get('/')->assertStatus(200)
            ->assertSee('In Stock Cream')
            ->assertDontSee('Hidden Zero Stock Serum');

        $this->get('/catalog')->assertStatus(200)
            ->assertSee('In Stock Cream')
            ->assertDontSee('Hidden Zero Stock Serum')
            ->assertDontSee('BrandZeroOnly');

        $this->get('/catalog?search=Hidden')->assertStatus(200)
            ->assertDontSee('Hidden Zero Stock Serum');

        $this->get('/sitemap.xml')->assertStatus(200)
            ->assertSee(route('product.show', $inStock->id))
            ->assertDontSee(route('product.show', $outOfStock->id));

        // Hidden in related products of in-stock item
        $this->get(route('product.show', $inStock->id))->assertStatus(200)
            ->assertDontSee('Hidden Zero Stock Serum');

        // Direct product URL remains accessible with out-of-stock status
        $this->get(route('product.show', $outOfStock->id))->assertStatus(200)
            ->assertSee('Hidden Zero Stock Serum')
            ->assertSee('Нет в наличии');
    }

    public function test_production_hardening_storage_traversal_promo_retention_and_oauth_fallback(): void
    {
        // 1. Directory traversal bypass attempts on /storage/{path} must be blocked (403 or 404) and never leak file contents
        foreach (['/storage/....//....//composer.json', '/storage/....//....//.env', '/storage/..%2F..%2Fcomposer.json'] as $maliciousPath) {
            $res = $this->get($maliciousPath);
            $this->assertTrue(in_array($res->status(), [403, 404], true));
            $this->assertStringNotContainsString('laravel/framework', (string)$res->getContent());
            $this->assertStringNotContainsString('APP_KEY', (string)$res->getContent());
        }

        // 2. Unconfigured Google OAuth redirects gracefully to /login instead of 500
        config(['services.google.client_id' => '', 'services.google.client_secret' => '']);
        $this->get('/auth/google/redirect')->assertRedirect('/login');

        // 3. Promo code stays active on /checkout when background /api/wishlist/ids is requested,
        //    and clears only when navigating to another HTML page like /about
        $cat = $this->createCategory('Promo Cat', 'promo-cat');
        $product = Product::create([
            'category_id' => $cat->id,
            'name' => 'Promo Serum',
            'slug' => 'promo-serum',
            'price' => 100,
            'stock' => 5,
            'is_active' => true,
        ]);
        PromoCode::create([
            'code' => 'PROD10',
            'discount_type' => 'percent',
            'discount_value' => 10,
            'min_order' => 0,
            'is_active' => true,
        ]);

        $this->postJson('/api/cart/add', ['product_id' => $product->id, 'qty' => 1])->assertStatus(200);
        $this->postJson('/api/cart/promo', ['code' => 'PROD10'])->assertStatus(200);

        // Background AJAX calls on checkout must NOT wipe promo
        $this->getJson('/api/wishlist/ids')->assertStatus(200);
        $this->getJson('/api/cart')->assertStatus(200)
            ->assertJsonPath('totals.discount', 10);

        // Navigating away to /about clears promo
        $this->get('/about')->assertStatus(200);
        $this->getJson('/api/cart')->assertStatus(200)
            ->assertJsonPath('totals.discount', 0);
    }

    public function test_order_uses_fresh_db_price_and_rejects_inactive_products(): void
    {
        $cat = $this->createCategory('Fresh Price Cat', 'fresh-price-cat');
        $product = Product::create([
            'category_id' => $cat->id,
            'name' => 'Dynamic Cream',
            'slug' => 'dynamic-cream',
            'price' => 50,
            'stock' => 10,
            'is_active' => true,
        ]);

        $this->postJson('/api/cart/add', ['product_id' => $product->id, 'qty' => 2])->assertStatus(200);

        // Price changes in DB before checkout completes
        $product->update(['price' => 80]);

        $res = $this->postJson('/api/order/place', [
            'customer_name' => 'Test User',
            'customer_email' => 'fresh@example.com',
            'customer_phone' => '+375291234567',
            'payment_method' => 'cash',
            'delivery_method' => 'pickup',
        ]);

        $res->assertStatus(200)
            ->assertJsonPath('total', 160);

        // Deactivated product in cart must be rejected
        $product->update(['is_active' => true]);
        $this->postJson('/api/cart/add', ['product_id' => $product->id, 'qty' => 1])->assertStatus(200);
        $product->update(['is_active' => false]);

        $this->postJson('/api/order/place', [
            'customer_name' => 'Test User',
            'customer_email' => 'fresh2@example.com',
            'customer_phone' => '+375291234567',
            'payment_method' => 'cash',
            'delivery_method' => 'pickup',
        ])->assertStatus(422);
    }
}
