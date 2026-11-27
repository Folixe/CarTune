<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Service;
use App\Models\User;
use App\Models\WorkshopBooking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        Role::findOrCreate('admin', 'web');
        $admin = User::factory()->create(['role' => 'admin']);
        $admin->assignRole('admin');
        return $admin;
    }

    private function createCustomer(): User
    {
        Role::findOrCreate('pembeli', 'web');
        $customer = User::factory()->create(['role' => 'customer']);
        $customer->assignRole('pembeli');
        return $customer;
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/dashboard')->assertRedirect('/login');
    }

    public function test_customer_is_forbidden_from_admin_dashboard(): void
    {
        $customer = $this->createCustomer();

        $this->actingAs($customer)->get('/admin')->assertForbidden();
        $this->actingAs($customer)->get('/admin/dashboard')->assertForbidden();
    }

    public function test_admin_dashboard_has_removed_sections_and_shows_5_essential_cards(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertOk();
        $response->assertSee('Dashboard Admin');
        $response->assertSee('Pusat monitoring operasional CarTune SCA');

        // Removed sections and cards
        $response->assertDontSee('Aksi Cepat');
        $response->assertDontSee('Perlu Perhatian');
        $response->assertDontSee('Pelanggan terdaftar');
        $response->assertDontSee('Pembeli terdaftar');

        // Retained 5 essential statistic cards
        $response->assertSee('Total Pesanan');
        $response->assertSee('Pesanan Hari Ini');
        $response->assertSee('Workshop Aktif');
        $response->assertSee('Produk Aktif');
        $response->assertSee('Layanan Aktif');

        // Empty states for sections
        $response->assertSee('Tidak ada pekerjaan workshop aktif');
        $response->assertSee('Belum ada pesanan');

        // Sidebar badge must NOT be visible when count is 0
        $response->assertDontSee('pembayaran menunggu verifikasi');
    }

    public function test_admin_dashboard_displays_accurate_metrics_and_real_data(): void
    {
        $admin = $this->createAdmin();
        $customer = $this->createCustomer();

        // 1. Create Categories, Products, and Services
        $category = Category::create([
            'name' => 'Audio System',
            'slug' => 'audio-system',
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $category->id,
            'name' => 'Subwoofer Pioneer X',
            'slug' => 'subwoofer-pioneer-x',
            'price' => 1250000,
            'stock' => 5,
            'is_active' => true,
        ]);

        $service = Service::create([
            'name' => 'Custom Box Subwoofer',
            'slug' => 'custom-box-subwoofer',
            'price' => 750000,
            'pricing_type' => 'fixed',
            'duration_days_min' => 2,
            'duration_days_max' => 2,
            'is_active' => true,
        ]);

        // 2. Create Orders
        $order1 = Order::create([
            'user_id' => $customer->id,
            'order_number' => 'CT-DASH-0001',
            'status' => 'pending_payment',
            'subtotal' => 1250000,
            'shipping_cost' => 0,
            'total' => 1250000,
            'requires_shipping' => false,
            'shipping_name' => 'Budi Santoso',
            'created_at' => now(),
        ]);

        $order2 = Order::create([
            'user_id' => $customer->id,
            'order_number' => 'CT-DASH-0002',
            'status' => 'processing',
            'subtotal' => 750000,
            'shipping_cost' => 0,
            'total' => 750000,
            'requires_shipping' => false,
            'shipping_name' => 'Ahmad Dani',
            'created_at' => now(),
        ]);

        // 3. Create Waiting Verification Payment
        $payment = Payment::create([
            'order_id' => $order1->id,
            'payment_method' => 'transfer',
            'amount' => 1250000,
            'bank_name' => 'BCA',
            'account_name' => 'Budi Santoso',
            'account_number' => '8820129381',
            'proof_path' => 'payments/proof.jpg',
        ]);
        $payment->payment_status = 'waiting_verification';
        $payment->save();

        // 4. Create Active Workshop Booking
        WorkshopBooking::create([
            'order_id' => $order2->id,
            'service_id' => $service->id,
            'service_name' => $service->name,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDay()->toDateString(),
            'booking_date' => now()->toDateString(),
            'duration_days' => 2,
            'vehicle_type' => 'Toyota Avanza',
            'status' => 'confirmed',
        ]);

        // 5. Test Dashboard output
        $response = $this->actingAs($admin)->get('/admin');

        $response->assertOk();

        // Check Workshop Active section has booking
        $response->assertSee('CT-DASH-0002');
        $response->assertSee('Ahmad Dani');
        $response->assertSee('Custom Box Subwoofer');
        $response->assertSee('Toyota Avanza');
        $response->assertSee('Hari ke-1 dari 2');

        // Check Recent Orders table
        $response->assertSee('CT-DASH-0001');
        $response->assertSee('CT-DASH-0002');
        $response->assertSee('Menunggu Verifikasi');
        $response->assertSee('Diproses');

        // Sidebar must show notification badge for waiting verification payment
        $response->assertSee('aria-label="1 pembayaran menunggu verifikasi"', false);
    }

    public function test_sidebar_badge_updates_dynamically_with_payment_status(): void
    {
        $admin = $this->createAdmin();
        $customer = $this->createCustomer();

        $order1 = Order::create([
            'user_id' => $customer->id,
            'order_number' => 'CT-ORD-1',
            'status' => 'pending_payment',
            'subtotal' => 100000,
            'shipping_cost' => 0,
            'total' => 100000,
            'requires_shipping' => false,
        ]);
        $order2 = Order::create([
            'user_id' => $customer->id,
            'order_number' => 'CT-ORD-2',
            'status' => 'pending_payment',
            'subtotal' => 200000,
            'shipping_cost' => 0,
            'total' => 200000,
            'requires_shipping' => false,
        ]);

        $p1 = Payment::create([
            'order_id' => $order1->id,
            'payment_method' => 'transfer',
            'amount' => 100000,
        ]);
        $p1->payment_status = 'waiting_verification';
        $p1->save();

        $p2 = Payment::create([
            'order_id' => $order2->id,
            'payment_method' => 'transfer',
            'amount' => 200000,
        ]);
        $p2->payment_status = 'waiting_verification';
        $p2->save();

        // 1. Initial: 2 waiting verification
        $resp1 = $this->actingAs($admin)->get('/admin');
        $resp1->assertSee('aria-label="2 pembayaran menunggu verifikasi"', false);

        // 2. Approve one payment -> 1 remains
        $p1->payment_status = 'paid';
        $p1->save();

        $resp2 = $this->actingAs($admin)->get('/admin');
        $resp2->assertSee('aria-label="1 pembayaran menunggu verifikasi"', false);

        // 3. Reject second payment -> 0 remains -> badge must not be rendered
        $p2->payment_status = 'rejected';
        $p2->save();

        $resp3 = $this->actingAs($admin)->get('/admin');
        $resp3->assertDontSee('pembayaran menunggu verifikasi');
    }

    public function test_sidebar_notification_not_accessible_by_guest_or_buyer(): void
    {
        $customer = $this->createCustomer();

        $order = Order::create([
            'user_id' => $customer->id,
            'order_number' => 'CT-BUYER-ORD',
            'status' => 'pending_payment',
            'subtotal' => 100000,
            'shipping_cost' => 0,
            'total' => 100000,
            'requires_shipping' => false,
        ]);
        $p = Payment::create([
            'order_id' => $order->id,
            'payment_method' => 'transfer',
            'amount' => 100000,
        ]);
        $p->payment_status = 'waiting_verification';
        $p->save();

        // Customer opening customer portal or orders does not see admin sidebar notification
        $response = $this->actingAs($customer)->get('/orders');
        $response->assertOk();
        $response->assertDontSee('pembayaran menunggu verifikasi');

        // Guest on public page does not see admin sidebar notification
        $guestResponse = $this->get('/');
        $guestResponse->assertOk();
        $guestResponse->assertDontSee('pembayaran menunggu verifikasi');
    }
}
