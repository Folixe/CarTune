<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class OrderDocumentTest extends TestCase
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

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->assignRole('admin');
        return $user;
    }

    private function createOrderWithPayment(User $user, string $paymentStatus = 'pending'): Order
    {
        $category = Category::create([
            'name' => 'Audio Speaker',
            'slug' => 'audio-speaker-' . uniqid(),
            'is_active' => true,
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Subwoofer Pioneer 12 Inch',
            'slug' => 'subwoofer-pioneer-' . uniqid(),
            'price' => 1250000.0,
            'stock' => 10,
            'is_active' => true,
        ]);

        $orderNumber = 'CT-' . date('Ymd') . '-' . strtoupper(\Illuminate\Support\Str::random(5));

        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => $orderNumber,
            'pickup_code' => null,
            'status' => $paymentStatus === 'paid' ? 'paid' : 'pending_payment',
            'subtotal' => 1250000.0,
            'shipping_cost' => 0.0,
            'total' => 1250000.0,
            'requires_shipping' => false,
            'shipping_name' => $user->name,
            'shipping_phone' => $user->phone ?: '081234567890',
        ]);

        $order->items()->create([
            'product_id' => $product->id,
            'service_id' => null,
            'item_type' => 'product',
            'item_name' => $product->name,
            'price' => $product->price,
            'quantity' => 1,
            'subtotal' => 1250000.0,
        ]);

        $payment = new Payment([
            'order_id' => $order->id,
            'payment_method' => 'transfer',
            'amount' => 1250000.0,
            'bank_name' => 'BCA',
            'account_name' => 'CarTune SCA',
            'account_number' => '1234567890',
            'paid_at' => $paymentStatus === 'paid' ? now() : null,
        ]);
        $payment->payment_status = $paymentStatus;
        $payment->verified_at = $paymentStatus === 'paid' ? now() : null;
        $payment->save();

        return $order;
    }

    public function test_guest_is_redirected_to_login_when_accessing_document(): void
    {
        $customer = $this->customer();
        $order = $this->createOrderWithPayment($customer, 'paid');

        $response = $this->get(route('orders.document', $order));
        $response->assertRedirect(route('login'));
    }

    public function test_customer_cannot_download_document_when_payment_is_pending(): void
    {
        $customer = $this->customer();
        $order = $this->createOrderWithPayment($customer, 'pending');

        $response = $this->actingAs($customer)->get(route('orders.document', $order));
        $response->assertStatus(403);
    }

    public function test_customer_cannot_download_document_when_payment_is_waiting_verification(): void
    {
        $customer = $this->customer();
        $order = $this->createOrderWithPayment($customer, 'waiting_verification');

        $response = $this->actingAs($customer)->get(route('orders.document', $order));
        $response->assertStatus(403);
    }

    public function test_customer_cannot_download_document_when_payment_is_rejected(): void
    {
        $customer = $this->customer();
        $order = $this->createOrderWithPayment($customer, 'rejected');

        $response = $this->actingAs($customer)->get(route('orders.document', $order));
        $response->assertStatus(403);
    }

    public function test_customer_cannot_download_another_customer_document(): void
    {
        $customerA = $this->customer();
        $customerB = $this->customer();
        $orderA = $this->createOrderWithPayment($customerA, 'paid');

        $response = $this->actingAs($customerB)->get(route('orders.document', $orderA));
        $response->assertStatus(403);
    }

    public function test_customer_can_download_pdf_document_when_payment_is_paid(): void
    {
        $customer = $this->customer();
        $order = $this->createOrderWithPayment($customer, 'paid');

        $response = $this->actingAs($customer)->get(route('orders.document', $order));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');

        $expectedFilename = "CarTune-SCA-{$order->order_number}.pdf";
        $this->assertStringContainsString($expectedFilename, $response->headers->get('content-disposition'));

        // Verify PDF output binary starts with %PDF
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_admin_can_download_paid_order_document(): void
    {
        $customer = $this->customer();
        $admin = $this->admin();
        $order = $this->createOrderWithPayment($customer, 'paid');

        $response = $this->actingAs($admin)->get(route('orders.document', $order));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_my_orders_and_detail_show_download_button_only_when_paid(): void
    {
        $customer = $this->customer();
        $unpaidOrder = $this->createOrderWithPayment($customer, 'pending');

        // Unpaid: Download button is NOT present, notice is displayed
        $unpaidDetail = $this->actingAs($customer)->get(route('orders.show', $unpaidOrder));
        $unpaidDetail->assertOk();
        $unpaidDetail->assertDontSee(route('orders.document', $unpaidOrder));
        $unpaidDetail->assertSee('Nota &amp; tiket pengambilan tersedia untuk diunduh setelah pembayaran berhasil diverifikasi', false);

        // Paid: Download button is present
        $paidOrder = $this->createOrderWithPayment($customer, 'paid');

        $paidDetail = $this->actingAs($customer)->get(route('orders.show', $paidOrder));
        $paidDetail->assertOk();
        $paidDetail->assertSee(route('orders.document', $paidOrder));
        $paidDetail->assertSee('Download Nota &amp; Tiket PDF', false);

        // Orders list also shows download button for paid order
        $ordersList = $this->actingAs($customer)->get(route('orders.index'));
        $ordersList->assertOk();
        $ordersList->assertSee(route('orders.document', $paidOrder));
        $ordersList->assertDontSee(route('orders.document', $unpaidOrder));
    }

    public function test_historical_order_preserves_price_snapshot_when_master_price_changes(): void
    {
        $customer = $this->customer();
        $order = $this->createOrderWithPayment($customer, 'paid');

        // Admin modifies master product price from 1.250.000 to 2.500.000
        $product = Product::first();
        $product->update(['price' => 2500000.0]);

        $response = $this->actingAs($customer)->get(route('orders.document', $order));
        $response->assertOk();

        // Order and item snapshots remain unchanged
        $order->refresh();
        $this->assertEquals(1250000.0, (float) $order->total);
        $this->assertEquals(1250000.0, (float) $order->items->first()->price);
    }
}
