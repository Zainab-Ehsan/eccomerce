<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopFlowTest extends TestCase
{
    use RefreshDatabase;

    private function product(string $name = 'Widget', float $price = 1000, int $stock = 10, array $extra = []): Product
    {
        $category = Category::firstOrCreate(['slug' => 'gadgets'], ['name' => 'Gadgets']);

        $product = Product::create($extra + [
            'category_id' => $category->id,
            'name' => $name,
            'slug' => str($name)->slug()->toString(),
            'price' => $price,
            'is_active' => true,
        ]);

        Inventory::create(['product_id' => $product->id, 'quantity' => $stock, 'low_stock_threshold' => 2]);

        return $product;
    }

    private function shipping(array $override = []): array
    {
        return $override + [
            'shipping_name' => 'Zainab Ehsan',
            'shipping_email' => 'z@example.com',
            'shipping_phone' => '0300-1234567',
            'shipping_address' => 'House 1, Street 2',
            'shipping_city' => 'Wah Cantt',
            'payment_method' => 'cod',
        ];
    }

    public function test_search_and_category_filter(): void
    {
        $this->product('Red Lamp', 500);
        $this->product('Blue Chair', 900);

        $this->get('/products?q=lamp')->assertSee('Red Lamp')->assertDontSee('Blue Chair');
        $this->get('/products?min_price=800')->assertSee('Blue Chair')->assertDontSee('Red Lamp');
        $this->get('/products?sort=price_desc')->assertOk();
    }

    public function test_inactive_products_are_hidden_and_cannot_be_added(): void
    {
        $p = $this->product('Hidden', 100, 5, ['is_active' => false]);

        $this->get('/products')->assertDontSee('Hidden');
        $this->post("/cart/{$p->id}")->assertNotFound();
    }

    public function test_guest_can_add_to_cart_and_quantity_is_capped_by_stock(): void
    {
        $p = $this->product('Widget', 1000, 3);

        $this->post("/cart/{$p->id}", ['quantity' => 10]);
        $this->get('/cart')->assertOk()->assertSee('Widget');

        $this->assertSame(3, session('cart.items')[$p->id]);
    }

    public function test_cart_update_and_remove(): void
    {
        $p = $this->product();

        $this->post("/cart/{$p->id}");
        $this->patch("/cart/{$p->id}", ['quantity' => 4]);
        $this->assertSame(4, session('cart.items')[$p->id]);

        $this->delete("/cart/{$p->id}");
        $this->assertArrayNotHasKey($p->id, session('cart.items', []));
    }

    public function test_checkout_requires_login(): void
    {
        $this->get('/checkout')->assertRedirect('/login');
    }

    public function test_checkout_with_empty_cart_redirects_to_cart(): void
    {
        $this->actingAs(User::factory()->create())->get('/checkout')->assertRedirect('/cart');
    }

    public function test_customer_can_place_order_and_stock_is_reduced(): void
    {
        $user = User::factory()->create();
        $p = $this->product('Widget', 1000, 10);

        $this->actingAs($user)->post("/cart/{$p->id}", ['quantity' => 2]);

        $response = $this->post('/checkout', $this->shipping());

        $order = Order::first();
        $response->assertRedirect(route('orders.show', $order));

        $this->assertSame('pending', $order->status);
        // 2 x 1000 = 2000 + Rs. 250 shipping (below free-shipping threshold)
        $this->assertEquals(2250.00, (float) $order->total);
        $this->assertSame(8, $p->inventory()->first()->quantity);
        $this->assertCount(1, $order->items);
        $this->assertEmpty(session('cart.items', []));
    }

    public function test_free_shipping_over_threshold(): void
    {
        $user = User::factory()->create();
        $p = $this->product('Pricey', 6000, 5);

        $this->actingAs($user)->post("/cart/{$p->id}");
        $this->post('/checkout', $this->shipping());

        $this->assertEquals(0.0, (float) Order::first()->shipping);
        $this->assertEquals(6000.0, (float) Order::first()->total);
    }

    public function test_order_cannot_exceed_stock(): void
    {
        $user = User::factory()->create();
        $p = $this->product('Widget', 1000, 5);

        $this->actingAs($user)->post("/cart/{$p->id}", ['quantity' => 3]);

        // someone else buys most of the stock before checkout
        Inventory::where('product_id', $p->id)->update(['quantity' => 1]);

        $this->from('/checkout')->post('/checkout', $this->shipping())->assertSessionHasErrors('cart');

        $this->assertSame(0, Order::count());
        $this->assertSame(1, $p->inventory()->first()->quantity);
    }

    public function test_checkout_validates_shipping_fields(): void
    {
        $user = User::factory()->create();
        $p = $this->product();
        $this->actingAs($user)->post("/cart/{$p->id}");

        $this->post('/checkout', $this->shipping(['shipping_phone' => 'abc', 'shipping_city' => '']))
            ->assertSessionHasErrors(['shipping_phone', 'shipping_city']);
    }

    public function test_percent_coupon_is_applied_and_usage_counted(): void
    {
        $user = User::factory()->create();
        $p = $this->product('Widget', 1000, 10);
        $coupon = Coupon::create(['code' => 'TEN', 'type' => 'percent', 'value' => 10, 'min_subtotal' => 0, 'is_active' => true]);

        $this->actingAs($user)->post("/cart/{$p->id}", ['quantity' => 2]);
        $this->post('/cart/coupon', ['code' => 'ten'])->assertSessionHas('success');
        $this->post('/checkout', $this->shipping());

        $order = Order::first();
        $this->assertEquals(200.0, (float) $order->discount);
        $this->assertEquals(2050.0, (float) $order->total); // 2000 - 200 + 250 shipping
        $this->assertSame('TEN', $order->coupon_code);
        $this->assertSame(1, $coupon->fresh()->used_count);
    }

    public function test_invalid_expired_and_minimum_coupons_are_rejected(): void
    {
        $p = $this->product('Widget', 1000, 10);
        Coupon::create(['code' => 'OLD', 'type' => 'fixed', 'value' => 50, 'expires_at' => now()->subDay(), 'is_active' => true]);
        Coupon::create(['code' => 'BIG', 'type' => 'fixed', 'value' => 50, 'min_subtotal' => 5000, 'is_active' => true]);

        $this->post("/cart/{$p->id}");

        $this->post('/cart/coupon', ['code' => 'NOPE'])->assertSessionHas('error');
        $this->post('/cart/coupon', ['code' => 'OLD'])->assertSessionHas('error');
        $this->post('/cart/coupon', ['code' => 'BIG'])->assertSessionHas('error');
        $this->assertNull(session('cart.coupon'));
    }

    public function test_customer_can_cancel_pending_order_and_stock_returns(): void
    {
        $user = User::factory()->create();
        $p = $this->product('Widget', 1000, 10);

        $this->actingAs($user)->post("/cart/{$p->id}", ['quantity' => 3]);
        $this->post('/checkout', $this->shipping());
        $order = Order::first();
        $this->assertSame(7, $p->inventory()->first()->quantity);

        $this->post("/account/orders/{$order->number}/cancel")->assertSessionHas('success');

        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame(10, $p->inventory()->first()->quantity);
    }

    public function test_shipped_order_cannot_be_cancelled_by_customer(): void
    {
        $user = User::factory()->create();
        $order = $this->makeOrder($user, 'shipped');

        $this->actingAs($user)->post("/account/orders/{$order->number}/cancel")->assertSessionHas('error');
        $this->assertSame('shipped', $order->fresh()->status);
    }

    public function test_customer_cannot_view_someone_elses_order(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $order = $this->makeOrder($owner);

        $this->actingAs($other)->get("/account/orders/{$order->number}")->assertNotFound();
        $this->actingAs($owner)->get("/account/orders/{$order->number}")->assertOk()->assertSee($order->number);
    }

    public function test_wishlist_toggle(): void
    {
        $user = User::factory()->create();
        $p = $this->product();

        $this->actingAs($user)->post("/wishlist/{$p->id}");
        $this->assertSame(1, $user->wishlistItems()->count());
        $this->get('/wishlist')->assertSee('Widget');

        $this->post("/wishlist/{$p->id}");
        $this->assertSame(0, $user->wishlistItems()->count());
    }

    public function test_review_is_one_per_user_and_updates(): void
    {
        $user = User::factory()->create();
        $p = $this->product();

        $this->actingAs($user)->post("/products/{$p->slug}/reviews", ['rating' => 5, 'comment' => 'Great']);
        $this->post("/products/{$p->slug}/reviews", ['rating' => 3]);

        $this->assertSame(1, $p->reviews()->count());
        $this->assertSame(3, $p->reviews()->first()->rating);
        $this->post("/products/{$p->slug}/reviews", ['rating' => 9])->assertSessionHasErrors('rating');
    }

    public function test_profile_update_and_password_change(): void
    {
        $user = User::factory()->create(['password' => 'OldPass@123']);

        $this->actingAs($user)->put('/account/profile', ['name' => 'New Name', 'email' => $user->email])
            ->assertSessionHasNoErrors();
        $this->assertSame('New Name', $user->fresh()->name);

        $this->put('/account/password', ['current_password' => 'wrong', 'password' => 'NewPass@123', 'password_confirmation' => 'NewPass@123'])
            ->assertSessionHasErrors('current_password');

        $this->put('/account/password', ['current_password' => 'OldPass@123', 'password' => 'NewPass@123', 'password_confirmation' => 'NewPass@123'])
            ->assertSessionHasNoErrors();
    }

    public function test_admin_can_manage_orders_and_cancel_restocks(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create();
        $p = $this->product('Widget', 1000, 10);

        $this->actingAs($customer)->post("/cart/{$p->id}", ['quantity' => 2]);
        $this->post('/checkout', $this->shipping());
        $order = Order::first();

        $this->actingAs($admin)->get('/admin/orders')->assertOk()->assertSee($order->number);

        $this->put("/admin/orders/{$order->number}", ['status' => 'shipped', 'payment_status' => 'paid']);
        $this->assertSame('shipped', $order->fresh()->status);
        $this->assertSame('paid', $order->fresh()->payment_status);

        $this->put("/admin/orders/{$order->number}", ['status' => 'cancelled', 'payment_status' => 'unpaid']);
        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame(10, $p->inventory()->first()->quantity);

        // cancelled orders cannot be reopened
        $this->put("/admin/orders/{$order->number}", ['status' => 'pending', 'payment_status' => 'unpaid'])
            ->assertSessionHas('error');
        $this->assertSame('cancelled', $order->fresh()->status);
    }

    public function test_customer_cannot_reach_admin_sections(): void
    {
        $this->actingAs(User::factory()->create());

        foreach (['/admin/orders', '/admin/categories', '/admin/coupons', '/admin/users'] as $url) {
            $this->get($url)->assertForbidden();
        }
    }

    public function test_admin_dashboard_and_crud_pages_load(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        foreach (['/admin/dashboard', '/admin/orders', '/admin/categories', '/admin/categories/create',
            '/admin/coupons', '/admin/coupons/create', '/admin/users', '/admin/products/create'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_admin_can_crud_categories_and_coupons(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $this->post('/admin/categories', ['name' => 'Toys'])->assertRedirect('/admin/categories');
        $cat = Category::where('slug', 'toys')->firstOrFail();
        $this->put("/admin/categories/{$cat->id}", ['name' => 'Toys & Games']);
        $this->assertSame('toys-games', $cat->fresh()->slug);

        $this->product(); // gives 'gadgets' a product
        $gadgets = Category::where('slug', 'gadgets')->first();
        $this->delete("/admin/categories/{$gadgets->id}")->assertSessionHas('error');
        $this->delete("/admin/categories/{$cat->id}");
        $this->assertDatabaseMissing('categories', ['id' => $cat->id]);

        $this->post('/admin/coupons', ['code' => 'save5', 'type' => 'percent', 'value' => 5]);
        $this->assertDatabaseHas('coupons', ['code' => 'SAVE5']);
        $this->post('/admin/coupons', ['code' => 'bad', 'type' => 'percent', 'value' => 150])
            ->assertSessionHasErrors('value');
    }

    public function test_admin_product_with_sale_price_and_sku(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $cat = Category::create(['name' => 'X', 'slug' => 'x']);

        $this->post('/admin/products', [
            'category_id' => $cat->id, 'name' => 'Sale Item', 'price' => 800, 'compare_at_price' => 1000,
            'sku' => 'SKU-1', 'quantity' => 5, 'low_stock_threshold' => 1, 'is_active' => 1, 'is_featured' => 1,
        ])->assertRedirect('/admin/products');

        $p = Product::where('slug', 'sale-item')->firstOrFail();
        $this->assertTrue($p->isOnSale());
        $this->assertSame(20, $p->discountPercent());
        $this->assertTrue($p->is_featured);

        $this->post('/admin/products', [
            'category_id' => $cat->id, 'name' => 'Bad Sale', 'price' => 800, 'compare_at_price' => 500,
            'quantity' => 1, 'low_stock_threshold' => 1,
        ])->assertSessionHasErrors('compare_at_price');
    }

    private function makeOrder(User $user, string $status = 'pending'): Order
    {
        return Order::create($this->shipping(['payment_method' => 'cod']) + [
            'number' => Order::generateNumber(), 'user_id' => $user->id, 'status' => $status,
            'subtotal' => 100, 'total' => 100,
        ]);
    }
}
