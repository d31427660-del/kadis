<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_promo_code_validation_with_minimum_order(): void
    {
        // 1. Create a category and product
        $category = \App\Models\Category::create([
            'name' => 'Test Cat',
            'slug' => 'test-cat',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $product = \App\Models\Product::create([
            'category_id' => $category->id,
            'name' => 'Test Product',
            'slug' => 'test-product',
            'price' => 100.00,
            'stock' => 10,
            'is_active' => true,
        ]);

        // 2. Create a promo code with min_order = 50
        $promo = \App\Models\PromoCode::create([
            'code' => 'TEST50',
            'discount_type' => 'fixed',
            'discount_value' => 10.00,
            'min_order' => 50.00,
            'is_active' => true,
        ]);

        // 3. Add product to cart
        $this->postJson('/api/cart/add', [
            'product_id' => $product->id,
            'qty' => 1
        ])->assertStatus(200);

        // 4. Try applying promo code
        $response = $this->postJson('/api/cart/promo', [
            'code' => 'TEST50'
        ]);

        $response->assertStatus(200)
                 ->assertJsonPath('success', true)
                 ->assertJsonPath('discount', 10);
    }

    public function test_quiz_recommendation_returns_correct_products(): void
    {
        // 1. Create categories (Toner = 127, Serum = 128, Cream = 125)
        $tonerCat = new \App\Models\Category(['name' => 'Toner', 'slug' => 'toner', 'sort_order' => 1, 'is_active' => true]);
        $tonerCat->id = 127;
        $tonerCat->save();

        $serumCat = new \App\Models\Category(['name' => 'Serum', 'slug' => 'serum', 'sort_order' => 2, 'is_active' => true]);
        $serumCat->id = 128;
        $serumCat->save();

        $creamCat = new \App\Models\Category(['name' => 'Cream', 'slug' => 'cream', 'sort_order' => 3, 'is_active' => true]);
        $creamCat->id = 125;
        $creamCat->save();

        // 2. Create products for each category
        $toner = \App\Models\Product::create([
            'category_id' => 127,
            'name' => 'Гиалуроновый тонер',
            'slug' => 'hyaluron-toner',
            'price' => 20.00,
            'stock' => 10,
            'is_active' => true,
        ]);

        $serum = \App\Models\Product::create([
            'category_id' => 128,
            'name' => 'Антивозрастная сыворотка с ретинолом',
            'slug' => 'retinol-serum',
            'price' => 45.00,
            'stock' => 5,
            'is_active' => true,
        ]);

        $cream = \App\Models\Product::create([
            'category_id' => 125,
            'name' => 'Увлажняющий крем',
            'slug' => 'moist-cream',
            'price' => 35.00,
            'stock' => 8,
            'is_active' => true,
        ]);

        // 3. Post to quiz endpoint
        $response = $this->postJson('/api/quiz/result', [
            'skin_type' => 'dry',
            'skin_goal' => 'anti-age',
            'skin_concern' => 'wrinkles',
            'email' => 'test@example.com',
        ]);

        $response->assertStatus(200)
                 ->assertJsonPath('success', true)
                 ->assertJsonCount(3, 'products');

        $products = $response->json('products');
        $this->assertEquals('hyaluron-toner', $products[0]['slug']);
        $this->assertEquals('retinol-serum', $products[1]['slug']);
        $this->assertEquals('moist-cream', $products[2]['slug']);
    }

    public function test_promo_code_does_not_apply_to_discounted_products(): void
    {
        // 1. Create a category and products (one discounted, one full price)
        $category = \App\Models\Category::create([
            'name' => 'Skin Care',
            'slug' => 'skin-care',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        // Full price product (100 BYN)
        $productFullPrice = \App\Models\Product::create([
            'category_id' => $category->id,
            'name' => 'Full Price Cream',
            'slug' => 'full-price-cream',
            'price' => 100.00,
            'stock' => 10,
            'is_active' => true,
        ]);

        // Already discounted product (150 BYN original, 100 BYN sale price)
        $productDiscounted = \App\Models\Product::create([
            'category_id' => $category->id,
            'name' => 'On Sale Cream',
            'slug' => 'on-sale-cream',
            'price' => 100.00,
            'price_old' => 150.00,
            'stock' => 10,
            'is_active' => true,
        ]);

        // 2. Create a 10% promo code
        $promo = \App\Models\PromoCode::create([
            'code' => 'SAVE10',
            'discount_type' => 'percent',
            'discount_value' => 10.00,
            'min_order' => 0.00,
            'is_active' => true,
        ]);

        // 3. Add BOTH to cart
        $this->postJson('/api/cart/add', [
            'product_id' => $productFullPrice->id,
            'qty' => 1
        ])->assertStatus(200);

        $this->postJson('/api/cart/add', [
            'product_id' => $productDiscounted->id,
            'qty' => 1
        ])->assertStatus(200);

        // 4. Apply promo code
        $response = $this->postJson('/api/cart/promo', [
            'code' => 'SAVE10'
        ]);

        // The discount should ONLY apply to the full price cream (10% of 100 = 10 BYN),
        // and NOT to the discounted cream (which would be 20 BYN total discount if applied to both).
        $response->assertStatus(200)
                 ->assertJsonPath('success', true)
                 ->assertJsonPath('discount', 10);
    }

    public function test_promo_code_can_be_removed(): void
    {
        $category = \App\Models\Category::create([
            'name' => 'Skin Care',
            'slug' => 'skin-care',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $product = \App\Models\Product::create([
            'category_id' => $category->id,
            'name' => 'Cream',
            'slug' => 'cream',
            'price' => 100.00,
            'stock' => 10,
            'is_active' => true,
        ]);

        $promo = \App\Models\PromoCode::create([
            'code' => 'SAVE10',
            'discount_type' => 'percent',
            'discount_value' => 10.00,
            'min_order' => 0.00,
            'is_active' => true,
        ]);

        // Add to cart
        $this->postJson('/api/cart/add', [
            'product_id' => $product->id,
            'qty' => 1
        ])->assertStatus(200);

        // Apply promo code
        $this->postJson('/api/cart/promo', [
            'code' => 'SAVE10'
        ])->assertStatus(200);

        // Verify promo is active in cart
        $cartResponse = $this->getJson('/api/cart');
        $cartResponse->assertStatus(200)
                     ->assertJsonPath('totals.discount', 10);

        // Remove promo code
        $removeResponse = $this->postJson('/api/cart/promo/remove');
        $removeResponse->assertStatus(200)
                       ->assertJsonPath('totals.discount', 0)
                       ->assertJsonPath('totals.promo', null);
    }

    public function test_promo_code_resets_when_navigating_away_from_checkout(): void
    {
        $category = \App\Models\Category::create([
            'name' => 'Skin Care',
            'slug' => 'skin-care',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $product = \App\Models\Product::create([
            'category_id' => $category->id,
            'name' => 'Cream',
            'slug' => 'cream',
            'price' => 100.00,
            'stock' => 10,
            'is_active' => true,
        ]);

        $promo = \App\Models\PromoCode::create([
            'code' => 'SAVE10',
            'discount_type' => 'percent',
            'discount_value' => 10.00,
            'min_order' => 0.00,
            'is_active' => true,
        ]);

        // Add to cart
        $this->postJson('/api/cart/add', [
            'product_id' => $product->id,
            'qty' => 1
        ])->assertStatus(200);

        // Apply promo code
        $this->postJson('/api/cart/promo', [
            'code' => 'SAVE10'
        ])->assertStatus(200);

        // Verify promo is active in cart
        $this->getJson('/api/cart')
             ->assertStatus(200)
             ->assertJsonPath('totals.discount', 10);

        // Simulate visiting catalog (navigating away)
        $this->get('/catalog')->assertStatus(200);

        // Verify promo is forgotten
        $this->getJson('/api/cart')
             ->assertStatus(200)
             ->assertJsonPath('totals.discount', 0)
             ->assertJsonPath('totals.promo', null);
    }

    public function test_legacy_301_redirects()
    {
        $redirect = \Illuminate\Support\Facades\DB::table('legacy_redirects')
            ->where('target_type', 'product')
            ->first();
            
        if ($redirect) {
            $response = $this->get('/' . $redirect->source_slug);
            $response->assertStatus(301);
            $response->assertRedirect(route('product.show', $redirect->target_id));
        }
    }

    public function test_delivery_pricing_tiered_rules(): void
    {
        $category = \App\Models\Category::create(['name' => 'Cat', 'slug' => 'cat', 'sort_order' => 1, 'is_active' => true]);
        $productLow = \App\Models\Product::create([
            'category_id' => $category->id,
            'name' => 'Low Price Item',
            'slug' => 'low-item',
            'price' => 50.00,
            'stock' => 10,
            'is_active' => true,
        ]);

        // 1. Courier delivery under 100 BYN (50 BYN + 7 BYN = 57 BYN)
        $this->postJson('/api/cart/add', ['product_id' => $productLow->id, 'qty' => 1]);
        $resCourier = $this->postJson('/api/order/place', [
            'customer_name' => 'Иван Иванов',
            'customer_email' => 'ivan@example.com',
            'customer_phone' => '+375291234567',
            'delivery_method' => 'courier',
            'city' => 'Минск',
            'address' => 'ул. Ленина, 1',
            'payment_method' => 'card',
        ]);
        $resCourier->assertStatus(200)->assertJsonPath('total', 57);

        // 2. Europost delivery under 100 BYN (50 BYN + 5 BYN = 55 BYN)
        $this->postJson('/api/cart/add', ['product_id' => $productLow->id, 'qty' => 1]);
        $resEuropost = $this->postJson('/api/order/place', [
            'customer_name' => 'Иван Иванов',
            'customer_email' => 'ivan@example.com',
            'customer_phone' => '+375291234567',
            'delivery_method' => 'europost',
            'ep_surname' => 'Иванов',
            'ep_firstname' => 'Иван',
            'ep_phone' => '+375291234567',
            'ep_department' => 'Отделение 1',
            'payment_method' => 'erip',
        ]);
        $resEuropost->assertStatus(200)->assertJsonPath('total', 55);

        // 3. Belpost delivery under 100 BYN (50 BYN + 6 BYN = 56 BYN)
        $this->postJson('/api/cart/add', ['product_id' => $productLow->id, 'qty' => 1]);
        $resBelpost = $this->postJson('/api/order/place', [
            'customer_name' => 'Иван Иванов',
            'customer_email' => 'ivan@example.com',
            'customer_phone' => '+375291234567',
            'delivery_method' => 'belpost',
            'bp_surname' => 'Иванов',
            'bp_firstname' => 'Иван',
            'bp_patronymic' => 'Иванович',
            'bp_region' => 'Минская',
            'bp_city' => 'Минск',
            'bp_index' => '220000',
            'bp_street' => 'Ленина',
            'bp_house' => '1',
            'bp_phone' => '+375291234567',
            'payment_method' => 'erip',
        ]);
        $resBelpost->assertStatus(200)->assertJsonPath('total', 56);

        // 4. Free delivery when subtotal >= 100 BYN
        $productHigh = \App\Models\Product::create([
            'category_id' => $category->id,
            'name' => 'High Price Item',
            'slug' => 'high-item',
            'price' => 120.00,
            'stock' => 10,
            'is_active' => true,
        ]);
        $this->postJson('/api/cart/add', ['product_id' => $productHigh->id, 'qty' => 1]);
        $resFree = $this->postJson('/api/order/place', [
            'customer_name' => 'Иван Иванов',
            'customer_email' => 'ivan@example.com',
            'customer_phone' => '+375291234567',
            'delivery_method' => 'courier',
            'city' => 'Минск',
            'address' => 'ул. Ленина, 1',
            'payment_method' => 'card',
        ]);
        $resFree->assertStatus(200)->assertJsonPath('total', 120);
    }

    public function test_inventory_oversell_prevention(): void
    {
        $category = \App\Models\Category::create(['name' => 'Cat', 'slug' => 'cat2', 'sort_order' => 1, 'is_active' => true]);
        $product = \App\Models\Product::create([
            'category_id' => $category->id,
            'name' => 'Limited Stock Item',
            'slug' => 'limited-item',
            'price' => 50.00,
            'stock' => 2,
            'is_active' => true,
        ]);

        $this->postJson('/api/cart/add', ['product_id' => $product->id, 'qty' => 2]);
        
        // Simulating stock decreased to 1 before checkout is completed
        $product->update(['stock' => 1]);

        $res = $this->postJson('/api/order/place', [
            'customer_name' => 'Иван Иванов',
            'customer_email' => 'ivan@example.com',
            'customer_phone' => '+375291234567',
            'delivery_method' => 'pickup',
            'payment_method' => 'card',
        ]);

        $res->assertStatus(422);
        $this->assertStringContainsString('Недостаточно товара', $res->json('error'));
    }

    public function test_admin_order_status_update_and_inventory_restoration(): void
    {
        $admin = \App\Models\Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@kadis.by',
            'password' => bcrypt('secret123'),
            'role' => 'superadmin',
            'is_active' => true,
        ]);

        $category = \App\Models\Category::create(['name' => 'Cat Admin', 'slug' => 'cat-admin', 'sort_order' => 1, 'is_active' => true]);
        $product = \App\Models\Product::create([
            'category_id' => $category->id,
            'name' => 'Admin Test Product',
            'slug' => 'admin-test-product',
            'price' => 50.00,
            'stock' => 10,
            'is_active' => true,
        ]);

        $this->postJson('/api/cart/add', ['product_id' => $product->id, 'qty' => 2]);
        $orderRes = $this->postJson('/api/order/place', [
            'customer_name' => 'Тест Клиент',
            'customer_email' => 'client@example.com',
            'customer_phone' => '+375291234567',
            'delivery_method' => 'pickup',
            'payment_method' => 'card',
        ]);
        $orderRes->assertStatus(200);
        $orderNumber = $orderRes->json('order_number');
        $order = \App\Models\Order::where('order_number', $orderNumber)->firstOrFail();
        
        $this->assertEquals('delivered', $order->status);
        $this->assertEquals(8, $product->fresh()->stock);

        // Act as admin
        $this->actingAs($admin, 'admin');

        // 1. Update admin note while keeping delivered
        $res = $this->post("/admin/orders/{$order->id}/update", [
            'status' => 'delivered',
            'admin_note' => 'Сборка заказа на складе',
        ]);
        $res->assertSessionHasNoErrors();
        $this->assertEquals('delivered', $order->fresh()->status);
        $this->assertEquals(8, $product->fresh()->stock);

        // 2. Refund order -> inventory should be restored to 10
        $resRefund = $this->post("/admin/orders/{$order->id}/update", [
            'status' => 'refunded',
            'admin_note' => 'Клиент вернул товар',
        ]);
        $resRefund->assertSessionHasNoErrors();
        $this->assertEquals('refunded', $order->fresh()->status);
        $this->assertEquals(10, $product->fresh()->stock);

        // 3. Re-opening refunded order back to delivered should be blocked
        $resReopen = $this->post("/admin/orders/{$order->id}/update", [
            'status' => 'delivered',
            'admin_note' => 'Попытка вернуть в завершённые',
        ]);
        $resReopen->assertSessionHasErrors(['status']);
        $this->assertEquals('refunded', $order->fresh()->status);
        $this->assertEquals(10, $product->fresh()->stock);
    }

    public function test_seo_sitemap_and_schema_markup(): void
    {
        $category = \App\Models\Category::create(['name' => 'SEO Cat', 'slug' => 'seo-cat', 'sort_order' => 1, 'is_active' => true]);
        $product = \App\Models\Product::create([
            'category_id' => $category->id,
            'name' => 'SEO Cream Lux',
            'slug' => 'seo-cream-lux',
            'price' => 85.00,
            'stock' => 5,
            'sku' => 'SKU-SEO-85',
            'is_active' => true,
        ]);

        // 1. Verify Sitemap XML
        $sitemapRes = $this->get('/sitemap.xml');
        $sitemapRes->assertStatus(200);
        $this->assertStringContainsString('application/xml', $sitemapRes->headers->get('Content-Type'));
        $this->assertStringContainsString('<urlset', $sitemapRes->getContent());
        $this->assertStringContainsString('/product/' . $product->id, $sitemapRes->getContent());

        // 2. Verify Store Schema.org on homepage
        $homeRes = $this->get('/');
        $homeRes->assertStatus(200);
        $this->assertStringContainsString('CosmeticsStore', $homeRes->getContent());
        $this->assertStringContainsString('KADIS', $homeRes->getContent());

        // 3. Verify Product Schema.org on product page
        $productRes = $this->get('/product/' . $product->id);
        $productRes->assertStatus(200);
        $this->assertStringContainsString('"@type": "Product"', $productRes->getContent());
        $this->assertStringContainsString('"priceCurrency": "BYN"', $productRes->getContent());
        $this->assertStringContainsString('"sku": "SKU-SEO-85"', $productRes->getContent());
    }

    public function test_admin_dashboard_today_orders_monitoring_and_data_feed(): void
    {
        $admin = \App\Models\Admin::create([
            'name' => 'Admin Manager',
            'email' => 'manager@kadis.by',
            'password' => bcrypt('secret123'),
            'role' => 'manager',
            'is_active' => true,
        ]);

        $orderToday = \App\Models\Order::create([
            'order_number' => 'KDS-TODAY-001',
            'status' => 'processing',
            'payment_method' => 'card',
            'payment_status' => 'paid',
            'delivery_method' => 'courier',
            'customer_name' => 'Ольга Сидорова',
            'customer_email' => 'olga@example.com',
            'customer_phone' => '+375291112233',
            'city' => 'Минск',
            'address' => 'ул. Ленина 10, кв. 5',
            'subtotal' => 120.00,
            'shipping' => 7.00,
            'total' => 127.00,
            'comment' => 'Позвонить за 30 мин',
            'created_at' => now(),
        ]);

        \App\Models\OrderItem::create([
            'order_id' => $orderToday->id,
            'name' => 'Anua PDRN Lip Serum',
            'brand' => 'Anua',
            'price' => 69.00,
            'qty' => 1,
            'total' => 69.00,
        ]);

        $this->actingAs($admin, 'admin');

        $res = $this->get('/admin');
        $res->assertStatus(200);
        $res->assertSee('Заказы на сегодня');
        $res->assertSee('KDS-TODAY-001');
        $res->assertSee('Ольга Сидорова');
        $res->assertSee('+375291112233');
        $res->assertSee('Скопировать заказы для доставки');
        $res->assertSee('orderQuickViewModal');
    }

    public function test_prestige_atelier_profile_page_renders_with_kadis_club_without_tiers(): void
    {
        $user = \App\Models\User::create([
            'name' => 'Екатерина Романова',
            'email' => 'ekaterina@example.com',
            'phone' => '+375298889900',
            'password' => bcrypt('password123'),
            'loyalty_points' => 350,
            'loyalty_tier' => 'bronze', // database column still exists
            'total_spent' => 1250.00,
            'is_active' => true,
        ]);

        $order = \App\Models\Order::create([
            'order_number' => 'KDS-VIP-777',
            'user_id' => $user->id,
            'status' => 'processing',
            'payment_method' => 'card',
            'payment_status' => 'paid',
            'delivery_method' => 'courier',
            'customer_name' => 'Екатерина Романова',
            'customer_email' => 'ekaterina@example.com',
            'customer_phone' => '+375298889900',
            'city' => 'Минск',
            'address' => 'пр-т Победителей 20',
            'subtotal' => 200.00,
            'shipping' => 0.00,
            'total' => 200.00,
        ]);

        $this->actingAs($user);

        $res = $this->get('/profile');
        $res->assertStatus(200);

        // Check Prestige Atelier elements
        $res->assertSee('prestige-profile-page');
        $res->assertSee('KADIS CLUB');
        $res->assertSee('Екатерина Романова');
        $res->assertSee('350');
        $res->assertSee('3% Кэшбэк на счет');
        $res->assertSee('Оплата до 50% чека');
        $res->assertSee('Активный заказ KDS-VIP-777');
        $res->assertSee('В сборке');
        $res->assertSee('История заказов');
        $res->assertSee('Личные данные');
        $res->assertSee('Безопасность');

        // Verify that tier labels (Silver Member, Gold Member, Platinum VIP) are NOT rendered
        $res->assertDontSee('Silver Member');
        $res->assertDontSee('Gold Member');
        $res->assertDontSee('Platinum VIP');
        $res->assertDontSee('Bronze Member');
    }
}



