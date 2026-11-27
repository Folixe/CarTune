<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CheckoutLayoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        \App\Models\BusinessSetting::clearCache();
        Role::firstOrCreate(['name' => 'pembeli']);
        Role::firstOrCreate(['name' => 'admin']);
    }

    private function customer(): User
    {
        $user = User::factory()->create();
        $user->assignRole('pembeli');
        return $user;
    }

    private function createProductWithCart(User $user): Product
    {
        $category = Category::create([
            'name' => 'Audio Parts',
            'slug' => 'audio-parts-' . uniqid(),
            'is_active' => true,
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Tweeter Set CarTune',
            'slug' => 'tweeter-set-' . uniqid(),
            'price' => 350000.0,
            'stock' => 10,
            'is_active' => true,
        ]);

        $cart = $user->getOrCreateCart();
        $cart->items()->create([
            'product_id' => $product->id,
            'service_id' => null,
            'quantity' => 1,
            'price' => $product->price,
        ]);

        return $product;
    }

    public function test_guest_is_redirected_from_checkout(): void
    {
        $response = $this->get(route('checkout.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_checkout_page_renders_with_customer_sidebar_and_active_cart_menu(): void
    {
        $customer = $this->customer();
        $this->createProductWithCart($customer);

        $response = $this->actingAs($customer)->get(route('checkout.index'));

        $response->assertStatus(200);

        // Uses shared customer sidebar layout
        $response->assertSee('id="customer-sidebar"', false);
        $response->assertSee('Menu Pembeli');
        $response->assertSee('Dashboard');
        $response->assertDontSee('Catalog');
        $response->assertSee('Layanan');
        $response->assertSee('Cart');
        $response->assertSee('My Orders');
        $response->assertSee('Profile');
        $response->assertSee('Logout');

        // Cart menu is ACTIVE on /checkout
        $response->assertSee('bg-amber-500/15 text-amber-400 font-semibold', false);

        // Header shows customer name and role badge
        $response->assertSee($customer->name);
        $response->assertSee('· Pembeli');

        // Old horizontal public navbar is NOT rendered
        $response->assertDontSee('id="public-mobile-nav"', false);

        // Workshop Pickup System Sections
        $response->assertSee('Checkout Pesanan');
        $response->assertSee('Informasi Pembeli');
        $response->assertSee('Nama Lengkap');
        $response->assertSee('Nomor WhatsApp / Telepon');
        $response->assertSee('Pengambilan di Bengkel');
        $response->assertSee('SCA Audio Purwokerto');
        $response->assertSee('Catatan Tambahan');
        $response->assertSee('Ringkasan Pesanan');
        $response->assertSee('Subtotal');
        $response->assertSee('Total Tagihan');
        $response->assertSee('Konfirmasi & Buat Pesanan', false);

        // Physical shipping fields and ongkir MUST NOT be present
        $response->assertDontSee('Alamat Lengkap');
        $response->assertDontSee('Kota / Kabupaten');
        $response->assertDontSee('Kode Pos');
        $response->assertDontSee('Ongkos Kirim');
    }

    public function test_checkout_creates_order_without_pickup_code_and_uses_customer_identity(): void
    {
        $customer = $this->customer();
        $product = $this->createProductWithCart($customer);

        $response = $this->actingAs($customer)->post(route('checkout.store'), [
            'customer_name' => 'Budi Pratama',
            'customer_phone' => '081234567899',
            'notes' => 'Diambil sore hari',
            'payment_method' => 'transfer',
        ]);

        $order = \App\Models\Order::first();
        $this->assertNotNull($order);
        $this->assertNull($order->pickup_code);
        $this->assertFalse((bool) $order->requires_shipping);
        $this->assertEquals(0, (float) $order->shipping_cost);
        $this->assertEquals($product->price, (float) $order->total);
        $this->assertEquals('Budi Pratama', $order->shipping_name);
        $this->assertEquals('081234567899', $order->shipping_phone);

        $response->assertRedirect(route('payment.show', $order));

        // Payment confirmation displays customer identity and workshop details, without pickup code
        $paymentPage = $this->actingAs($customer)->get(route('payment.show', $order));
        $paymentPage->assertOk();
        $paymentPage->assertSee('Budi Pratama');
        $paymentPage->assertSee('081234567899');
        $paymentPage->assertSee($order->order_number);
        $paymentPage->assertDontSee('Kode Pengambilan');
        $paymentPage->assertSee('SCA Audio Purwokerto');
    }

    public function test_orders_index_and_detail_display_customer_identity_without_pickup_code(): void
    {
        $customer = $this->customer();
        $this->createProductWithCart($customer);

        $this->actingAs($customer)->post(route('checkout.store'), [
            'customer_name' => 'Siti Aisyah',
            'customer_phone' => '085712345678',
            'payment_method' => 'cash',
        ]);

        $order = \App\Models\Order::first();
        $this->assertNotNull($order);

        // My Orders list
        $ordersList = $this->actingAs($customer)->get(route('orders.index'));
        $ordersList->assertOk();
        $ordersList->assertSee($order->order_number);
        $ordersList->assertSee('SCA Audio Purwokerto');
        $ordersList->assertDontSee('Kode:');

        // Order Detail displays customer identity and does not display pickup code
        $orderDetail = $this->actingAs($customer)->get(route('orders.show', $order));
        $orderDetail->assertOk();
        $orderDetail->assertSee($order->order_number);
        $orderDetail->assertSee('Siti Aisyah');
        $orderDetail->assertSee('085712345678');
        $orderDetail->assertSee('Nomor Pesanan');
        $orderDetail->assertSee('Nama Pemesan');
        $orderDetail->assertSee('No. HP / WhatsApp');
        $orderDetail->assertSee('Status Pembayaran');
        $orderDetail->assertSee('SCA Audio Purwokerto');
        $orderDetail->assertDontSee('Kode Pengambilan (Pickup Code)');
    }

    public function test_admin_can_search_order_by_name_phone_and_order_number(): void
    {
        $customer = $this->customer();
        $this->createProductWithCart($customer);

        $this->actingAs($customer)->post(route('checkout.store'), [
            'customer_name' => 'Doni Kusuma',
            'customer_phone' => '082198765432',
            'payment_method' => 'transfer',
        ]);

        $order = \App\Models\Order::first();

        $admin = User::factory()->create();
        $admin->assignRole('admin');

        // Search by name
        $nameSearch = $this->actingAs($admin)->get(route('admin.payments.index', ['search' => 'Doni Kusuma']));
        $nameSearch->assertOk();
        $nameSearch->assertSee($order->order_number);
        $nameSearch->assertSee('Doni Kusuma');

        // Search by phone
        $phoneSearch = $this->actingAs($admin)->get(route('admin.payments.index', ['search' => '082198765432']));
        $phoneSearch->assertOk();
        $phoneSearch->assertSee($order->order_number);

        // Search by order number
        $orderSearch = $this->actingAs($admin)->get(route('admin.payments.index', ['search' => $order->order_number]));
        $orderSearch->assertOk();
        $orderSearch->assertSee('Doni Kusuma');
    }
}
