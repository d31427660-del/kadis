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
}
