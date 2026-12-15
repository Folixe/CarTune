<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Workshop;
use App\Services\InventoryOrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class InventoryTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $customer;

    protected function setUp(): void
    {
        parent::setUp();
        Role::findOrCreate('admin');
        Role::findOrCreate('pembeli');
        $this->admin = User::factory()->create();
        $this->admin->assignRole('admin');
        $this->customer = $this->makeCustomer();
    }

    private function makeCustomer(): User
    {
        $customer = User::factory()->create(['phone' => '081234567890']);
        $customer->assignRole('pembeli');

        return $customer;
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function checkout(User $customer, Workshop $workshop, array $overrides = []): TestResponse
    {
        return $this->actingAs($customer)->from(route('inventory.checkout.index'))->post(route('inventory.checkout.store'), [
            'workshop_id' => $workshop->id,
            'customer_name' => 'Budi',
            'customer_phone' => '081234567890',
            ...$overrides,
        ]);
    }

    public function test_catalog_lists_only_orderable_items_with_workshop_and_stock(): void
    {
        $product = Product::factory()->create(['name' => 'Subwoofer Kolong', 'stock' => 4]);
        Product::factory()->inactive()->create(['name' => 'Barang Nonaktif']);
        Product::factory()->for(Workshop::factory()->inactive())->create(['name' => 'Bengkel Tutup']);

        $this->get(route('inventory.index'))
            ->assertOk()
            ->assertSee('Subwoofer Kolong')
            ->assertSee($product->workshop->name)
            ->assertSee('Stok: 4')
            ->assertDontSee('Barang Nonaktif')
            ->assertDontSee('Bengkel Tutup');

        $this->get(route('inventory.index', ['search' => 'tidak-ada']))->assertOk()->assertDontSee('Subwoofer Kolong');
    }

    public function test_customer_only_and_admin_only_areas_are_enforced(): void
    {
        $this->get(route('inventory.cart.index'))->assertRedirect(route('login'));
        $this->actingAs($this->admin)->get(route('inventory.cart.index'))->assertForbidden();
        $this->actingAs($this->customer)->get(route('admin.workshops.index'))->assertForbidden();
        $this->actingAs($this->customer)->post(route('admin.workshops.store'), ['name' => 'X', 'address' => 'Y'])->assertForbidden();
        $this->actingAs($this->admin)->get(route('admin.workshops.index'))->assertOk();
        $this->assertDatabaseCount('workshops', 0);
    }

    public function test_admin_manages_workshops_and_assigns_products(): void
    {
        $this->actingAs($this->admin)->get(route('admin.workshops.create'))->assertOk();
        $this->actingAs($this->admin)->post(route('admin.workshops.store'), [
            'name' => 'SCA Audio Purbalingga', 'address' => 'Jl. Raya 1', 'is_active' => '1',
        ])->assertRedirect(route('admin.workshops.index'));
        $workshop = Workshop::sole();
        $this->actingAs($this->admin)->get(route('admin.workshops.edit', $workshop))->assertOk()->assertSee('SCA Audio Purbalingga');

        $product = Product::factory()->create(['workshop_id' => null]);
        $this->actingAs($this->admin)->get(route('admin.products.edit', $product))->assertOk()->assertSee('Bengkel Pengambilan');
        $this->actingAs($this->admin)->put(route('admin.products.update', $product), [
            'name' => $product->name, 'category_id' => '', 'price' => 100000, 'stock' => 7, 'workshop_id' => $workshop->id, 'is_active' => '1',
        ])->assertRedirect(route('admin.products.index'));
        $this->assertSame($workshop->id, $product->fresh()->workshop_id);
        $this->actingAs($this->admin)->get(route('admin.products.index'))->assertOk()->assertSee('SCA Audio Purbalingga');
        $this->actingAs($this->admin)->get(route('admin.products.show', $product))->assertOk();

        $this->actingAs($this->admin)->delete(route('admin.workshops.destroy', $workshop))->assertSessionHas('info');
        $this->assertFalse($workshop->fresh()->is_active);
    }

    public function test_cart_rejects_quantity_above_stock_and_isolates_users(): void
    {
        $product = Product::factory()->create(['stock' => 3]);

        $this->actingAs($this->customer)->post(route('inventory.cart.store'), ['product_id' => $product->id, 'quantity' => 2])
            ->assertRedirect(route('inventory.cart.index'));
        $this->actingAs($this->customer)->post(route('inventory.cart.store'), ['product_id' => $product->id, 'quantity' => 2])
            ->assertSessionHas('error');
        $item = $this->customer->productCartItems()->sole();
        $this->assertSame(2, $item->quantity);
        $this->actingAs($this->customer)->get(route('inventory.cart.index'))->assertOk()->assertSee($product->name)->assertSee($product->workshop->name);

        $this->actingAs($this->customer)->patch(route('inventory.cart.update', $item->id), ['quantity' => 4])->assertSessionHas('error');
        $this->actingAs($this->customer)->patch(route('inventory.cart.update', $item->id), ['quantity' => 3])->assertSessionHas('success');
        $this->assertSame(3, $item->fresh()->quantity);

        $intruder = $this->makeCustomer();
        $this->actingAs($intruder)->patch(route('inventory.cart.update', $item->id), ['quantity' => 1])->assertNotFound();
        $this->actingAs($intruder)->delete(route('inventory.cart.destroy', $item->id))->assertNotFound();
        $this->assertSame(3, $item->fresh()->quantity);
    }

    public function test_checkout_creates_pending_pickup_order_and_reserves_stock(): void
    {
        $product = Product::factory()->create(['stock' => 5, 'price' => 150000]);
        $otherWorkshopProduct = Product::factory()->create(['stock' => 5]);
        $this->customer->productCartItems()->create(['product_id' => $product->id, 'quantity' => 2]);
        $this->customer->productCartItems()->create(['product_id' => $otherWorkshopProduct->id, 'quantity' => 1]);

        $this->actingAs($this->customer)->get(route('inventory.checkout.index', ['workshop' => $product->workshop_id]))
            ->assertOk()->assertSee($product->workshop->address);

        $response = $this->checkout($this->customer, $product->workshop);
        $order = Order::where('order_type', 'product')->sole();

        $response->assertRedirect(route('orders.show', $order));
        $this->assertSame('pending', $order->status);
        $this->assertSame('Menunggu Konfirmasi', $order->status_label);
        $this->assertSame($product->workshop_id, $order->workshop_id);
        $this->assertNotNull($order->status_changed_at);
        $this->assertEquals(300000, (float) $order->total);
        $this->assertSame(3, $product->fresh()->stock);
        $this->assertDatabaseHas('order_items', ['order_id' => $order->id, 'product_id' => $product->id, 'item_type' => 'product', 'quantity' => 2]);
        $this->assertDatabaseCount('payments', 0);
        $this->assertSame([$otherWorkshopProduct->id], $this->customer->productCartItems()->pluck('product_id')->all());

        $this->actingAs($this->customer)->get(route('orders.show', $order))
            ->assertOk()->assertSee($order->order_number)->assertSee('Ambil Barang di Bengkel')->assertDontSee('Selesaikan Pembayaran');
        $this->actingAs($this->customer)->get(route('payment.show', $order))->assertRedirect(route('orders.show', $order));
        $this->actingAs($this->customer)->get(route('orders.index'))->assertOk()->assertSee('Bayar di Bengkel');
    }

    public function test_checkout_rejects_stock_that_changed_after_adding_to_cart(): void
    {
        $product = Product::factory()->create(['stock' => 5]);
        $this->customer->productCartItems()->create(['product_id' => $product->id, 'quantity' => 4]);
        $product->update(['stock' => 2]);

        $this->checkout($this->customer, $product->workshop)->assertSessionHasErrors('cart');

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(2, $product->fresh()->stock);
        $this->assertSame(1, $this->customer->productCartItems()->count());
    }

    public function test_checkout_validates_pickup_workshop(): void
    {
        $product = Product::factory()->create();
        $this->customer->productCartItems()->create(['product_id' => $product->id, 'quantity' => 1]);
        $emptyWorkshop = Workshop::factory()->create();

        $this->checkout($this->customer, $emptyWorkshop)->assertSessionHasErrors('workshop_id');
        $this->checkout($this->customer, $product->workshop, ['workshop_id' => ''])->assertSessionHasErrors('workshop_id');
        $product->workshop->update(['is_active' => false]);
        $this->checkout($this->customer, $product->workshop)->assertSessionHasErrors('workshop_id');

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(10, $product->fresh()->stock);
    }

    public function test_empty_cart_cannot_reach_checkout(): void
    {
        $this->actingAs($this->customer)->get(route('inventory.checkout.index'))
            ->assertRedirect(route('inventory.cart.index'))->assertSessionHas('error');
    }

    public function test_competing_orders_cannot_oversell_stock(): void
    {
        $product = Product::factory()->create(['stock' => 3]);
        $rival = $this->makeCustomer();
        $this->customer->productCartItems()->create(['product_id' => $product->id, 'quantity' => 2]);
        $rival->productCartItems()->create(['product_id' => $product->id, 'quantity' => 2]);

        $orders = app(InventoryOrderService::class);
        $orders->placeOrder($this->customer, $product->workshop_id, ['customer_name' => 'A', 'customer_phone' => '0812345678']);

        try {
            $orders->placeOrder($rival, $product->workshop_id, ['customer_name' => 'B', 'customer_phone' => '0812345679']);
            $this->fail('The second order should not be placed.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('cart', $exception->errors());
        }

        $this->assertSame(1, $product->fresh()->stock);
        $this->assertSame(1, Order::count());
    }

    public function test_customer_cannot_see_another_customers_order(): void
    {
        $product = Product::factory()->create();
        $this->customer->productCartItems()->create(['product_id' => $product->id, 'quantity' => 1]);
        $this->checkout($this->customer, $product->workshop);
        $order = Order::sole();

        $this->actingAs($this->makeCustomer())->get(route('orders.show', $order))->assertForbidden();
        $this->actingAs($this->makeCustomer())->get(route('orders.index'))->assertOk()->assertDontSee($order->order_number);
    }

    public function test_admin_moves_order_through_transitions_and_cancel_releases_stock(): void
    {
        $product = Product::factory()->create(['stock' => 5]);
        $this->customer->productCartItems()->create(['product_id' => $product->id, 'quantity' => 2]);
        $this->checkout($this->customer, $product->workshop);
        $order = Order::sole();
        $this->travel(5)->minutes();

        $this->actingAs($this->customer)->patch(route('admin.orders.status', $order), ['status' => 'cancelled'])->assertForbidden();

        $this->actingAs($this->admin)->from(route('admin.orders.show', $order))
            ->patch(route('admin.orders.status', $order), ['status' => 'completed'])->assertSessionHasErrors('status');
        $this->assertSame('pending', $order->fresh()->status);

        $this->actingAs($this->admin)->patch(route('admin.orders.status', $order), ['status' => 'processing'])->assertSessionHas('success');
        $this->assertSame('processing', $order->fresh()->status);
        $this->assertTrue($order->fresh()->status_changed_at->gt($order->status_changed_at));
        $this->assertSame(3, $product->fresh()->stock);

        $this->actingAs($this->admin)->patch(route('admin.orders.status', $order), ['status' => 'cancelled'])->assertSessionHas('success');
        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame(5, $product->fresh()->stock);

        $this->actingAs($this->admin)->from(route('admin.orders.show', $order))
            ->patch(route('admin.orders.status', $order), ['status' => 'processing'])->assertSessionHasErrors('status');
        $this->assertSame(5, $product->fresh()->stock);
        $this->actingAs($this->admin)->get(route('admin.orders.show', $order))->assertOk()->assertSee('Status final');
    }

    public function test_completed_order_keeps_stock_deducted(): void
    {
        $product = Product::factory()->create(['stock' => 5]);
        $this->customer->productCartItems()->create(['product_id' => $product->id, 'quantity' => 2]);
        $this->checkout($this->customer, $product->workshop);
        $order = Order::sole();

        foreach (['processing', 'ready_for_pickup', 'completed'] as $status) {
            $this->actingAs($this->admin)->patch(route('admin.orders.status', $order), ['status' => $status])->assertSessionHas('success');
        }

        $this->assertSame('completed', $order->fresh()->status);
        $this->assertSame(3, $product->fresh()->stock);
        $this->actingAs($this->admin)->get(route('admin.orders.index', ['type' => 'product']))->assertOk()->assertSee($order->order_number);
    }
}
