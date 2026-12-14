<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\PromoCode;
use App\Models\User;
use App\Models\Order;
use App\Models\LoyaltyTransaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoyaltyTest extends TestCase
{
    use RefreshDatabase;

    private $user;
    private $category;
    private $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::create([
            'name' => 'Иван Иванов',
            'email' => 'ivan@example.com',
            'phone' => '+375291234567',
            'password' => bcrypt('password'),
            'loyalty_points' => 100,
            'loyalty_tier' => 'bronze',
            'total_spent' => 0.00,
            'is_active' => true,
        ]);

        $this->category = Category::create([
            'name' => 'Косметика',
            'slug' => 'cosmetics',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->product = Product::create([
            'category_id' => $this->category->id,
            'name' => 'Крем для лица',
            'slug' => 'face-cream',
            'price' => 100.00,
            'stock' => 10,
            'is_active' => true,
        ]);
    }

    /**
     * Test guest checkout does not earn or spend points.
     */
    public function test_guest_checkout_does_not_earn_or_spend_points(): void
    {
        // Add product to cart
        $this->postJson('/api/cart/add', [
            'product_id' => $this->product->id,
            'qty' => 1
        ])->assertStatus(200);

        // Place order as guest
        $response = $this->postJson('/api/order/place', [
            'customer_name' => 'Гость',
            'customer_email' => 'guest@example.com',
            'customer_phone' => '+375297654321',
            'payment_method' => 'card',
            'delivery_method' => 'pickup',
        ]);

        $response->assertStatus(200);
        $orderId = $response->json('order_id');
        $order = Order::find($orderId);

        $this->assertNull($order->user_id);
        $this->assertEquals(0, $order->points_spent);
        $this->assertEquals(0, $order->points_earned);
        $this->assertDatabaseCount('loyalty_transactions', 0);
    }

    /**
     * Test registered user checkout earns 3% points without promo code.
     */
    public function test_user_earns_three_percent_without_promo(): void
    {
        $this->actingAs($this->user);

        // Add product to cart
        $this->postJson('/api/cart/add', [
            'product_id' => $this->product->id,
            'qty' => 1
        ])->assertStatus(200);

        // Place order
        $response = $this->postJson('/api/order/place', [
            'customer_name' => $this->user->name,
            'customer_email' => $this->user->email,
            'customer_phone' => $this->user->phone,
            'payment_method' => 'card',
            'delivery_method' => 'pickup',
        ]);

        $response->assertStatus(200);
        $orderId = $response->json('order_id');
        $order = Order::find($orderId);

        // Subtotal = 100.00. 3% is 3 points.
        $this->assertEquals(3, $order->points_earned);
        $this->assertEquals(0, $order->points_spent);

        // Balance was 100, now should be 103
        $this->user->refresh();
        $this->assertEquals(103, $this->user->loyalty_points);

        // Check transaction log
        $this->assertDatabaseHas('loyalty_transactions', [
            'user_id' => $this->user->id,
            'order_id' => $order->id,
            'type' => 'earn',
            'points' => 3
        ]);
    }

    /**
     * Test registered user checkout does not earn points if promo code is used.
     */
    public function test_user_does_not_earn_points_with_promo(): void
    {
        $this->actingAs($this->user);

        $promo = PromoCode::create([
            'code' => 'SAVE10',
            'discount_type' => 'fixed',
            'discount_value' => 10.00,
            'min_order' => 0.00,
            'is_active' => true,
        ]);

        // Add to cart
        $this->postJson('/api/cart/add', [
            'product_id' => $this->product->id,
            'qty' => 1
        ])->assertStatus(200);

        // Apply promo code
        $this->postJson('/api/cart/promo', ['code' => 'SAVE10'])->assertStatus(200);

        // Place order
        $response = $this->postJson('/api/order/place', [
            'customer_name' => $this->user->name,
            'customer_email' => $this->user->email,
            'customer_phone' => $this->user->phone,
            'payment_method' => 'card',
            'delivery_method' => 'pickup',
        ]);

        $response->assertStatus(200);
        $order = Order::find($response->json('order_id'));

        // Promo is used, so points earned must be 0
        $this->assertEquals(0, $order->points_earned);
        $this->user->refresh();
        // Balance remains 100
        $this->assertEquals(100, $this->user->loyalty_points);
    }

    /**
     * Test registered user can toggle spending points (max 50% of subtotal).
     */
    public function test_user_can_spend_points_up_to_half(): void
    {
        $this->actingAs($this->user);

        // Add to cart
        $this->postJson('/api/cart/add', [
            'product_id' => $this->product->id, // Price is 100.00
            'qty' => 1
        ])->assertStatus(200);

        // Initial cart state shows points info
        $response = $this->getJson('/api/cart');
        $response->assertStatus(200)
                 ->assertJsonPath('totals.max_points_spendable', 50)
                 ->assertJsonPath('totals.points_applied', 0);

        // Enable points spending
        $this->postJson('/api/cart/points')->assertStatus(200);

        // Cart state shows points applied (min(100 points, 50% of subtotal) = 50)
        $response = $this->getJson('/api/cart');
        $response->assertStatus(200)
                 ->assertJsonPath('totals.points_applied', 50)
                 ->assertJsonPath('totals.total_promo', 50); // 100 subtotal - 50 points = 50 total

        // Place order
        $response = $this->postJson('/api/order/place', [
            'customer_name' => $this->user->name,
            'customer_email' => $this->user->email,
            'customer_phone' => $this->user->phone,
            'payment_method' => 'card',
            'delivery_method' => 'pickup',
        ]);

        $response->assertStatus(200);
        $order = Order::find($response->json('order_id'));

        $this->assertEquals(50, $order->points_spent);
        // Eearned points: 3% of 100 BYN (subtotal) = 3 points.
        $this->assertEquals(3, $order->points_earned);

        // User balance: 100 - 50 spent + 3 earned = 53
        $this->user->refresh();
        $this->assertEquals(53, $this->user->loyalty_points);

        // Verify transaction logs
        $this->assertDatabaseHas('loyalty_transactions', [
            'user_id' => $this->user->id,
            'order_id' => $order->id,
            'type' => 'spend',
            'points' => -50
        ]);

        $this->assertDatabaseHas('loyalty_transactions', [
            'user_id' => $this->user->id,
            'order_id' => $order->id,
            'type' => 'earn',
            'points' => 3
        ]);
    }

    /**
     * Test that cancellation returns spent points and voids earned points.
     */
    public function test_order_cancellation_adjusts_loyalty_balances(): void
    {
        $this->actingAs($this->user);

        // Add to cart and apply points
        $this->postJson('/api/cart/add', ['product_id' => $this->product->id, 'qty' => 1]);
        $this->postJson('/api/cart/points');

        // Place order (100 BYN, 50 points spent, 3 points earned)
        $placeRes = $this->postJson('/api/order/place', [
            'customer_name' => $this->user->name,
            'customer_email' => $this->user->email,
            'customer_phone' => $this->user->phone,
            'payment_method' => 'card',
            'delivery_method' => 'pickup',
        ]);

        $order = Order::find($placeRes->json('order_id'));
        $this->user->refresh();
        $this->assertEquals(53, $this->user->loyalty_points);

        // Now cancel order as admin (using the admin update route)
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password')
        ]);
        // Note: The route in web.php is Route::post('/admin/orders/{order}/update', ...)->middleware('auth:admin')
        // For testing the controller directly under auth:admin, let's use actingAs with 'admin' guard or run update method.
        $this->actingAs($admin, 'admin');

        $response = $this->post("/admin/orders/{$order->id}/update", [
            'status' => 'cancelled',
            'payment_status' => 'unpaid',
            'admin_note' => 'Order cancelled by customer request',
        ]);

        $response->assertStatus(302); // Redirect back
        $order->refresh();
        $this->assertEquals('cancelled', $order->status);

        // Check user balance:
        // Original: 100
        // Placed: 100 - 50 (spent) + 3 (earned) = 53
        // Cancelled: 53 + 50 (returned) - 3 (clawed back) = 100
        $this->user->refresh();
        $this->assertEquals(100, $this->user->loyalty_points);

        // Verify refund transaction logs
        $this->assertDatabaseHas('loyalty_transactions', [
            'user_id' => $this->user->id,
            'order_id' => $order->id,
            'type' => 'earn',
            'points' => 50,
            'description' => 'Возврат бонусов за отмененный заказ ' . $order->order_number
        ]);

        $this->assertDatabaseHas('loyalty_transactions', [
            'user_id' => $this->user->id,
            'order_id' => $order->id,
            'type' => 'expire',
            'points' => -3,
            'description' => 'Списание начисленных бонусов за отмененный заказ ' . $order->order_number
        ]);
    }

    /**
     * Test that gift card message is appended to the order item name.
     */
    public function test_gift_card_message_appended_to_order_item_name(): void
    {
        // Add a gift card to cart
        $this->postJson('/api/cart/add', [
            'type' => 'gift_card',
            'value' => 100,
            'format' => 'pdf',
            'recipient' => 'Даниил',
            'message' => 'С днем рождения!',
            'qty' => 1
        ])->assertStatus(200);

        // Place order
        $response = $this->postJson('/api/order/place', [
            'customer_name' => 'Daniil Harashchuk',
            'customer_email' => 'ml817137@gmail.com',
            'customer_phone' => '+375296474494',
            'payment_method' => 'card',
            'delivery_method' => 'pickup',
        ]);

        $response->assertStatus(200);
        $order = Order::find($response->json('order_id'));
        $orderItem = $order->items->first();

        // Check that item name contains the message/wishes
        $this->assertStringContainsString('С днем рождения!', $orderItem->name);
        $this->assertStringContainsString('Кому: Даниил', $orderItem->name);
    }
}
