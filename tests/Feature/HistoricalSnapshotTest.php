<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Service;
use App\Models\User;
use App\Models\WorkshopBooking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HistoricalSnapshotTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $customer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->customer = User::factory()->create(['role' => 'customer']);
    }

    public function test_product_price_change_does_not_mutate_historical_orders(): void
    {
        $category = Category::create([
            'name' => 'Audio Speaker',
            'slug' => 'audio-speaker',
            'is_active' => true,
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Speaker Coaxial SCA Pro',
            'slug' => 'speaker-coaxial-sca-pro',
            'price' => 1000000,
            'stock' => 10,
            'is_active' => true,
        ]);

        // Create historical order
        $order = Order::create([
            'user_id' => $this->customer->id,
            'order_number' => 'ORD-SNAP-01',
            'status' => 'paid',
            'subtotal' => 1000000,
            'total' => 1000000,
        ]);

        $orderItem = OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'item_type' => 'product',
            'item_name' => $product->name,
            'price' => 1000000,
            'quantity' => 1,
            'subtotal' => 1000000,
        ]);

        // Admin updates product price to Rp1.250.000
        $this->actingAs($this->admin);
        $response = $this->put(route('admin.products.update', $product), [
            'name' => $product->name,
            'category_id' => $category->id,
            'price' => 1250000,
            'stock' => 8,
            'is_active' => '1',
        ]);
        $response->assertRedirect(route('admin.products.index'));

        // Refresh models
        $product->refresh();
        $orderItem->refresh();

        $this->assertEquals(1250000, (int) $product->price);
        // CRITICAL: Historical order item must remain 1.000.000
        $this->assertEquals(1000000, (int) $orderItem->price);
        $this->assertEquals(1000000, (int) $orderItem->subtotal);

        // Customer viewing old order still sees 1.000.000
        $this->actingAs($this->customer);
        $showResponse = $this->get(route('orders.show', $order));
        $showResponse->assertOk();
        $showResponse->assertSee('1.000.000');
    }

    public function test_service_price_and_duration_change_does_not_mutate_historical_transactions(): void
    {
        $service = Service::create([
            'name' => 'Audio Custom Full',
            'slug' => 'audio-custom-full',
            'pricing_type' => 'fixed',
            'price' => 5000000,
            'duration_days_min' => 7,
            'duration_days_max' => 7,
            'daily_capacity' => 1,
            'is_active' => true,
        ]);

        $order = Order::create([
            'user_id' => $this->customer->id,
            'order_number' => 'ORD-SRV-SNAP',
            'status' => 'paid',
            'subtotal' => 5000000,
            'total' => 5000000,
        ]);

        $orderItem = OrderItem::create([
            'order_id' => $order->id,
            'service_id' => $service->id,
            'item_type' => 'service',
            'item_name' => $service->name,
            'price' => 5000000,
            'quantity' => 1,
            'subtotal' => 5000000,
        ]);

        $booking = WorkshopBooking::create([
            'order_id' => $order->id,
            'service_id' => $service->id,
            'service_name' => $service->name,
            'booking_date' => '2026-11-10',
            'start_date' => '2026-11-10',
            'end_date' => '2026-11-16',
            'duration_days' => 7,
            'estimated_duration_min' => 7,
            'estimated_duration_max' => 7,
            'vehicle_type' => 'Mobil Pribadi',
            'status' => 'confirmed',
        ]);

        // Admin updates service: price -> 7.000.000, duration -> 10 days
        $this->actingAs($this->admin);
        $response = $this->put(route('admin.services.update', $service), [
            'name' => $service->name,
            'pricing_type' => 'fixed',
            'price' => 7000000,
            'duration_days_min' => 10,
            'duration_days_max' => 14,
            'daily_capacity' => 2,
            'is_active' => '1',
        ]);
        $response->assertRedirect(route('admin.services.index'));

        $service->refresh();
        $orderItem->refresh();
        $booking->refresh();

        $this->assertEquals(7000000, (int) $service->price);
        $this->assertEquals(10, $service->duration_days_min);

        // Historical order item price remains unchanged
        $this->assertEquals(5000000, (int) $orderItem->price);
        // Historical booking duration remains unchanged
        $this->assertEquals(7, $booking->duration_days);
        $this->assertEquals('2026-11-16', $booking->end_date->toDateString());
    }

    public function test_product_with_orders_is_deactivated_instead_of_hard_deleted(): void
    {
        $product = Product::create([
            'name' => 'Amplifier 4CH SCA Legacy',
            'slug' => 'amplifier-4ch-sca-legacy',
            'price' => 2000000,
            'stock' => 5,
            'is_active' => true,
        ]);

        $order = Order::create([
            'user_id' => $this->customer->id,
            'order_number' => 'ORD-SAFE-DEL',
            'status' => 'paid',
            'subtotal' => 2000000,
            'total' => 2000000,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'item_type' => 'product',
            'item_name' => $product->name,
            'price' => 2000000,
            'quantity' => 1,
            'subtotal' => 2000000,
        ]);

        $this->actingAs($this->admin);
        $response = $this->delete(route('admin.products.destroy', $product));
        $response->assertRedirect(route('admin.products.index'));
        $response->assertSessionHas('info');

        // Product still exists in database, but is deactivated
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'is_active' => false,
        ]);

        // Inactive product is hidden from catalog
        $this->actingAs($this->customer);
        $catalogResponse = $this->get(route('products.index'));
        $catalogResponse->assertDontSee('Amplifier 4CH SCA Legacy');

        // But order details still show the product name
        $orderResponse = $this->get(route('orders.show', $order));
        $orderResponse->assertSee('Amplifier 4CH SCA Legacy');
    }

    public function test_admin_can_set_primary_image_for_product(): void
    {
        $product = Product::create([
            'name' => 'Head Unit Android 10"',
            'slug' => 'head-unit-android-10',
            'price' => 3000000,
            'stock' => 5,
            'is_active' => true,
        ]);

        $img1 = ProductImage::create([
            'product_id' => $product->id,
            'image_path' => 'products/sample1.jpg',
            'sort_order' => 0,
        ]);

        $img2 = ProductImage::create([
            'product_id' => $product->id,
            'image_path' => 'products/sample2.jpg',
            'sort_order' => 1,
        ]);

        $this->assertEquals($img1->id, $product->primaryImage()->id);

        // Admin sets img2 as primary
        $this->actingAs($this->admin);
        $response = $this->post(route('admin.products.images.set-primary', [$product, $img2]));
        $response->assertSessionHas('success');

        $product->refresh();
        $this->assertEquals($img2->id, $product->primaryImage()->id);
    }
}
