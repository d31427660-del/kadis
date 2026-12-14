<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Categories
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('parent_id')->nullable()->index();
            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->text('description')->nullable();
            $table->string('image', 255)->nullable();
            $table->unsignedTinyInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 2. Products
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->onDelete('restrict');
            $table->string('name', 255);
            $table->string('slug', 255)->unique();
            $table->string('brand', 100)->default('Kadis');
            $table->text('description')->nullable();
            $table->text('ingredients')->nullable();
            $table->decimal('price', 10, 2);
            $table->decimal('price_old', 10, 2)->nullable();
            $table->unsignedInteger('stock')->default(0);
            $table->string('sku', 50)->unique()->nullable();
            $table->string('image', 255)->nullable();
            $table->json('images')->nullable();
            $table->string('badge', 50)->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->decimal('rating', 3, 2)->default(5.00);
            $table->unsignedInteger('reviews_count')->default(0);
            $table->unsignedSmallInteger('weight_g')->nullable();
            $table->unsignedSmallInteger('volume_ml')->nullable();
            $table->timestamps();
        });

        // 3. Gift Sets
        Schema::create('gift_sets', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->string('slug', 255)->unique();
            $table->text('description')->nullable();
            $table->text('items_list')->nullable();
            $table->decimal('price', 10, 2);
            $table->decimal('price_old', 10, 2)->nullable();
            $table->string('image', 255)->nullable();
            $table->string('ribbon_text', 50)->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedTinyInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // 4. Admins
        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('email', 150)->unique();
            $table->string('password', 255);
            $table->enum('role', ['superadmin', 'manager'])->default('manager');
            $table->boolean('is_active')->default(true);
            $table->dateTime('last_login')->nullable();
            $table->timestamps();
        });

        // 5. Orders
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number', 30)->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->enum('status', ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled', 'refunded'])->default('pending');
            $table->enum('payment_method', ['card', 'cash', 'erip'])->default('card');
            $table->enum('payment_status', ['unpaid', 'paid', 'refunded'])->default('unpaid');
            $table->enum('delivery_method', ['courier', 'pickup', 'post'])->default('courier');
            $table->string('customer_name', 100);
            $table->string('customer_email', 150);
            $table->string('customer_phone', 20);
            $table->string('city', 100)->nullable();
            $table->string('address', 255)->nullable();
            $table->string('zip', 10)->nullable();
            $table->decimal('subtotal', 10, 2);
            $table->decimal('shipping', 10, 2)->default(0.00);
            $table->decimal('discount', 10, 2)->default(0.00);
            $table->decimal('total', 10, 2);
            $table->string('promo_code', 30)->nullable();
            $table->text('comment')->nullable();
            $table->text('admin_note')->nullable();
            $table->timestamps();
        });

        // 6. Order Items
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->foreignId('product_id')->nullable()->constrained('products')->onDelete('set null');
            $table->foreignId('gift_set_id')->nullable()->constrained('gift_sets')->onDelete('set null');
            $table->string('name', 255);
            $table->string('brand', 100)->nullable();
            $table->decimal('price', 10, 2);
            $table->unsignedSmallInteger('qty')->default(1);
            $table->decimal('total', 10, 2);
        });

        // 7. Promo Codes
        Schema::create('promo_codes', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->enum('discount_type', ['percent', 'fixed'])->default('percent');
            $table->decimal('discount_value', 10, 2);
            $table->decimal('min_order', 10, 2)->default(0.00);
            $table->unsignedInteger('max_uses')->nullable();
            $table->unsignedInteger('used_count')->default(0);
            $table->dateTime('expires_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 8. Newsletter Subscribers
        Schema::create('newsletter_subscribers', function (Blueprint $table) {
            $table->id();
            $table->string('email', 150)->unique();
            $table->boolean('promo_sent')->default(false);
            $table->boolean('is_active')->default(true);
            $table->enum('source', ['popup', 'footer', 'quiz'])->default('footer');
            $table->timestamps();
        });

        // 9. Reviews
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('author_name', 100);
            $table->string('author_city', 100)->nullable();
            $table->unsignedTinyInteger('rating')->default(5);
            $table->text('text');
            $table->boolean('is_approved')->default(false);
            $table->timestamps();
        });

        // 10. Wishlist
        Schema::create('wishlist', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->unique(['user_id', 'product_id']);
            $table->timestamps();
        });

        // 11. Blog Posts
        Schema::create('blog_posts', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255);
            $table->string('slug', 255)->unique();
            $table->string('category', 100)->nullable();
            $table->text('excerpt')->nullable();
            $table->longText('content')->nullable();
            $table->string('image', 255)->nullable();
            $table->unsignedTinyInteger('read_time')->default(5);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(false);
            $table->dateTime('published_at')->nullable();
            $table->timestamps();
        });

        // 12. Quiz Results
        Schema::create('quiz_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('session_id', 64)->nullable();
            $table->string('skin_type', 30)->nullable();
            $table->string('skin_goal', 30)->nullable();
            $table->string('skin_concern', 30)->nullable();
            $table->string('email', 150)->nullable();
            $table->timestamps();
        });

        // 13. Loyalty Transactions
        Schema::create('loyalty_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('order_id')->nullable()->constrained('orders')->onDelete('set null');
            $table->enum('type', ['earn', 'spend', 'bonus', 'expire'])->default('earn');
            $table->integer('points');
            $table->string('description', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loyalty_transactions');
        Schema::dropIfExists('quiz_results');
        Schema::dropIfExists('blog_posts');
        Schema::dropIfExists('wishlist');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('newsletter_subscribers');
        Schema::dropIfExists('promo_codes');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('admins');
        Schema::dropIfExists('gift_sets');
        Schema::dropIfExists('products');
        Schema::dropIfExists('categories');
    }
};
