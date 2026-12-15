<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Service;
use App\Models\ShopClosure;
use App\Models\User;
use App\Models\WorkshopBooking;
use App\Models\WorkshopSlot;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkshopTest extends TestCase
{
    use RefreshDatabase;

    private function customer(): User
    {
        return User::factory()->create(['role' => 'customer']);
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function createProduct(int $stock = 10, float $price = 500000.0): Product
    {
        $category = Category::create([
            'name' => 'Audio Parts',
            'slug' => 'audio-parts-'.uniqid(),
            'is_active' => true,
        ]);

        return Product::create([
            'category_id' => $category->id,
            'name' => 'Car Speaker Pro',
            'slug' => 'car-speaker-pro-'.uniqid(),
            'price' => $price,
            'stock' => $stock,
            'is_active' => true,
        ]);
    }

    private function createService(
        float $price = 250000.0,
        int $durationMin = 1,
        int $durationMax = 1,
        int $dailyCapacity = 3,
        string $name = 'Pemasangan TV'
    ): Service {
        return Service::create([
            'name' => $name,
            'slug' => 'service-'.uniqid(),
            'description' => 'Jasa audio mobil profesional CarTune SCA',
            'price' => $price,
            'pricing_type' => 'fixed',
            'duration_days_min' => $durationMin,
            'duration_days_max' => $durationMax,
            'daily_capacity' => $dailyCapacity,
            'is_active' => true,
        ]);
    }

    // ==========================================
    // 1. ADMIN SHOP CLOSURE CRUD & AUTH
    // ==========================================

    public function test_admin_can_crud_shop_closures(): void
    {
        $admin = $this->admin();

        // 1. View Index
        $response = $this->actingAs($admin)->get(route('admin.shop-closures.index'));
        $response->assertOk();

        // 2. Create
        $response = $this->actingAs($admin)->post(route('admin.shop-closures.store'), [
            'date' => '2026-10-25',
            'reason' => 'Libur Hari Raya',
        ]);
        $response->assertRedirect(route('admin.shop-closures.index'));
        $this->assertDatabaseHas('shop_closures', [
            'date' => '2026-10-25',
            'reason' => 'Libur Hari Raya',
        ]);

        $closure = ShopClosure::where('date', '2026-10-25')->first();

        // 3. Prevent Duplicate Date
        $duplicateResponse = $this->actingAs($admin)->post(route('admin.shop-closures.store'), [
            'date' => '2026-10-25',
            'reason' => 'Libur Lain',
        ]);
        $duplicateResponse->assertSessionHasErrors('date');

        // 4. Update
        $response = $this->actingAs($admin)->put(route('admin.shop-closures.update', $closure), [
            'date' => '2026-10-25',
            'reason' => 'Libur Nasional Diperbarui',
        ]);
        $response->assertRedirect(route('admin.shop-closures.index'));
        $this->assertDatabaseHas('shop_closures', [
            'id' => $closure->id,
            'reason' => 'Libur Nasional Diperbarui',
        ]);

        // 5. Delete
        $response = $this->actingAs($admin)->delete(route('admin.shop-closures.destroy', $closure));
        $response->assertRedirect(route('admin.shop-closures.index'));
        $this->assertDatabaseMissing('shop_closures', ['id' => $closure->id]);
    }

    public function test_customer_cannot_access_shop_closures(): void
    {
        $customer = $this->customer();

        $this->actingAs($customer)->get(route('admin.shop-closures.index'))->assertForbidden();
        $this->actingAs($customer)->post(route('admin.shop-closures.store'), [
            'date' => '2026-10-25',
            'reason' => 'Hack',
        ])->assertForbidden();
    }

    // ==========================================
    // 2. ADMIN WORKSHOP SLOTS & CALENDAR CRUD & AUTH
    // ==========================================

    public function test_admin_can_crud_workshop_slots(): void
    {
        $admin = $this->admin();

        // 1. View Index with active booking having service relation
        $service = $this->createService(name: 'Instalasi Subwoofer');
        $customer = $this->customer();
        $order = Order::create([
            'user_id' => $customer->id,
            'order_number' => 'CT-WORKSHOP-01',
            'status' => 'confirmed',
            'subtotal' => 250000,
            'shipping_cost' => 0,
            'total' => 250000,
            'requires_shipping' => false,
        ]);
        WorkshopBooking::create([
            'order_id' => $order->id,
            'service_id' => $service->id,
            'service_name' => $service->name,
            'booking_date' => now()->toDateString(),
            'start_date' => now()->toDateString(),
            'end_date' => now()->toDateString(),
            'duration_days' => 1,
            'status' => 'confirmed',
        ]);

        $this->actingAs($admin)->get(route('admin.workshop-slots.index'))
            ->assertOk()
            ->assertSee('Instalasi Subwoofer')
            ->assertSee('CT-WORKSHOP-01');

        // 2. Create Capacity Override
        $slotDate = now()->addDays(2)->toDateString();
        $response = $this->actingAs($admin)->post(route('admin.workshop-slots.store'), [
            'date' => $slotDate,
            'start_time' => '09:00',
            'end_time' => '11:00',
            'capacity' => 4,
            'is_active' => '1',
        ]);
        $response->assertRedirect(route('admin.workshop-slots.index', ['date' => $slotDate]));
        $this->assertDatabaseHas('workshop_slots', [
            'date' => $slotDate,
            'capacity' => 4,
            'is_active' => 1,
        ]);

        $slot = WorkshopSlot::where('date', $slotDate)->first();

        // 3. Toggle Active
        $this->actingAs($admin)->patch(route('admin.workshop-slots.toggle', $slot))
            ->assertRedirect();
        $this->assertFalse($slot->fresh()->is_active);

        // 4. Update
        $response = $this->actingAs($admin)->put(route('admin.workshop-slots.update', $slot), [
            'date' => $slotDate,
            'capacity' => 5,
            'is_active' => '1',
        ]);
        $response->assertRedirect(route('admin.workshop-slots.index', ['date' => $slotDate]));
        $this->assertDatabaseHas('workshop_slots', [
            'id' => $slot->id,
            'capacity' => 5,
        ]);

        // 5. Delete (Soft Delete)
        $this->actingAs($admin)->delete(route('admin.workshop-slots.destroy', $slot))
            ->assertRedirect(route('admin.workshop-slots.index', ['date' => $slotDate]));
        $this->assertSoftDeleted('workshop_slots', ['id' => $slot->id]);
    }

    public function test_customer_cannot_access_workshop_slots(): void
    {
        $customer = $this->customer();

        $this->actingAs($customer)->get(route('admin.workshop-slots.index'))->assertForbidden();
        $this->actingAs($customer)->post(route('admin.workshop-slots.store'), [
            'date' => now()->toDateString(),
            'capacity' => 2,
        ])->assertForbidden();
    }

    public function test_admin_workshop_slots_shows_empty_state_when_no_active_jobs(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)->get(route('admin.workshop-slots.index'));

        $response->assertOk();
        $response->assertSee('Pekerjaan Workshop Aktif');
        $response->assertSee('Menampilkan tanggal yang memiliki pekerjaan workshop aktif.');
        $response->assertSee('Belum Ada Pekerjaan Workshop');
        $response->assertSee('Tidak ada pekerjaan workshop aktif pada periode ini.');
        $response->assertDontSee('+ Atur Tanggal Ini');
    }

    public function test_admin_workshop_slots_only_renders_dates_with_active_jobs_and_handles_multiday(): void
    {
        $admin = $this->admin();
        $customer = $this->customer();
        $service = $this->createService(name: 'Custom Box Audio Multi-day');

        $order = Order::create([
            'user_id' => $customer->id,
            'order_number' => 'CT-MULTIDAY-01',
            'status' => 'confirmed',
            'subtotal' => 1500000,
            'shipping_cost' => 0,
            'total' => 1500000,
            'requires_shipping' => false,
        ]);

        $startDate = now()->startOfDay();
        $middleDate = now()->addDay()->startOfDay();
        $endDate = now()->addDays(2)->startOfDay();
        $outsideDate = now()->addDays(3)->startOfDay();

        WorkshopBooking::create([
            'order_id' => $order->id,
            'service_id' => $service->id,
            'service_name' => $service->name,
            'start_date' => $startDate->toDateString(),
            'end_date' => $endDate->toDateString(),
            'booking_date' => $startDate->toDateString(),
            'duration_days' => 3,
            'status' => 'confirmed',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.workshop-slots.index'));

        $response->assertOk();
        $response->assertDontSee('Belum Ada Pekerjaan Workshop');

        // Multi-day: all 3 active dates must appear
        $response->assertSee($startDate->translatedFormat('d M Y'));
        $response->assertSee($middleDate->translatedFormat('d M Y'));
        $response->assertSee($endDate->translatedFormat('d M Y'));

        $response->assertSee('Hari ke-1 dari 3 hari');
        $response->assertSee('Hari ke-2 dari 3 hari');
        $response->assertSee('Hari ke-3 dari 3 hari');

        // Date without active jobs must NOT appear as a card
        $response->assertDontSee($outsideDate->translatedFormat('d M Y'));
    }

    public function test_admin_workshop_slots_excludes_cancelled_and_completed_jobs(): void
    {
        $admin = $this->admin();
        $customer = $this->customer();
        $service = $this->createService(name: 'Pemasangan Speaker Canceled');

        // 1. Cancelled booking
        $order1 = Order::create([
            'user_id' => $customer->id,
            'order_number' => 'CT-CANCELLED-01',
            'status' => 'confirmed',
            'subtotal' => 500000,
            'shipping_cost' => 0,
            'total' => 500000,
            'requires_shipping' => false,
        ]);

        WorkshopBooking::create([
            'order_id' => $order1->id,
            'service_id' => $service->id,
            'service_name' => $service->name,
            'start_date' => now()->toDateString(),
            'end_date' => now()->toDateString(),
            'booking_date' => now()->toDateString(),
            'duration_days' => 1,
            'status' => 'cancelled',
        ]);

        // 2. Completed order booking
        $order2 = Order::create([
            'user_id' => $customer->id,
            'order_number' => 'CT-COMPLETED-01',
            'status' => 'completed',
            'subtotal' => 500000,
            'shipping_cost' => 0,
            'total' => 500000,
            'requires_shipping' => false,
        ]);

        WorkshopBooking::create([
            'order_id' => $order2->id,
            'service_id' => $service->id,
            'service_name' => 'Pemasangan Speaker Done',
            'start_date' => now()->toDateString(),
            'end_date' => now()->toDateString(),
            'booking_date' => now()->toDateString(),
            'duration_days' => 1,
            'status' => 'confirmed',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.workshop-slots.index'));

        $response->assertOk();
        $response->assertSee('Belum Ada Pekerjaan Workshop');
        $response->assertDontSee('CT-CANCELLED-01');
        $response->assertDontSee('CT-COMPLETED-01');
    }

    // ==========================================
    // 3. CHECKOUT BLOCKING ON SHOP CLOSURES
    // ==========================================

    public function test_checkout_is_blocked_when_shop_is_closed_today(): void
    {
        $today = now()->toDateString();
        ShopClosure::create([
            'date' => $today,
            'reason' => 'Renovasi Workshop & Libur Nasional',
        ]);

        $customer = $this->customer();
        $service = $this->createService(price: 1000000.0);

        // Customer adds a service to the cart (browsing & cart still work!)
        $this->actingAs($customer)->post(route('cart.add-service'), [
            'service_id' => $service->id,
            'quantity' => 1,
        ])->assertRedirect();

        // Customer visits checkout (page loads with closure warning)
        $checkoutPage = $this->actingAs($customer)->get(route('checkout.index'));
        $checkoutPage->assertOk();
        $checkoutPage->assertSee('Renovasi Workshop &amp; Libur Nasional', false);
        $checkoutPage->assertSee('Toko Tutup — Checkout Tidak Tersedia');

        // Customer attempts to post checkout (server-side validation strictly blocks!)
        $response = $this->actingAs($customer)->post(route('checkout.store'), [
            'shipping_name' => 'Budi Santoso',
            'shipping_phone' => '081234567890',
            'shipping_address' => 'Jl. Jenderal Sudirman No. 12',
            'shipping_city' => 'Purwokerto',
            'payment_method' => 'transfer',
        ]);

        $response->assertRedirect(route('cart.index'));
        $response->assertSessionHas('error');

        // Order is NOT created
        $this->assertDatabaseCount('orders', 0);

        // Cart items are preserved
        $cart = Cart::where('user_id', $customer->id)->first();
        $this->assertNotNull($cart);
        $this->assertEquals(1, $cart->items()->count());
    }

    public function test_product_only_checkout_does_not_create_an_order(): void
    {
        $customer = $this->customer();
        $product = $this->createProduct();

        $this->actingAs($customer)->post(route('cart.add-product'), [
            'product_id' => $product->id, 'quantity' => 1,
        ])->assertRedirect(route('services.index'))->assertSessionHas('error');
        $this->post(route('checkout.store'), ['payment_method' => 'cash'])
            ->assertRedirect(route('cart.index'))->assertSessionHas('error');
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_service_checkout_creates_booking_when_shop_is_open(): void
    {
        $customer = $this->customer();
        $service = $this->createService(price: 1500000.0);

        $this->actingAs($customer)->post(route('cart.add-service'), [
            'service_id' => $service->id,
            'quantity' => 1,
        ]);

        $response = $this->actingAs($customer)->post(route('checkout.store'), [
            'booking_start_date' => now()->addDay()->toDateString(),
            'shipping_name' => 'Ahmad Dani',
            'shipping_phone' => '081987654321',
            'shipping_address' => 'Jl. HR Bunyamin No. 5',
            'shipping_city' => 'Purwokerto',
            'payment_method' => 'cash',
        ]);

        $order = Order::first();
        $this->assertNotNull($order);
        $this->assertEquals('cash', $order->payment->payment_method);
        $this->assertSame($service->id, $order->workshopBooking->service_id);
        $response->assertRedirect(route('payment.show', $order));

        // Cart is cleared
        $cart = Cart::where('user_id', $customer->id)->first();
        $this->assertEquals(0, $cart->items()->count());
    }

    // ==========================================
    // 4. DAILY CAPACITY: ALLOWS UP TO CAPACITY & BLOCKS EXCESS
    // ==========================================

    public function test_daily_capacity_allows_up_to_capacity_and_blocks_excess(): void
    {
        $targetDate = now()->addDays(3)->toDateString();

        // Service: Pasang TV (duration 1 day, capacity 3 cars/day)
        $service = $this->createService(price: 200000.0, durationMin: 1, durationMax: 1, dailyCapacity: 3, name: 'Pasang TV Android');

        // Booking 1 (Customer 1)
        $user1 = $this->customer();
        $this->actingAs($user1)->post(route('cart.add-service'), ['service_id' => $service->id, 'quantity' => 1]);
        $resp1 = $this->actingAs($user1)->post(route('checkout.store'), [
            'booking_start_date' => $targetDate,
            'payment_method' => 'cash',
        ]);
        $resp1->assertRedirect();
        $this->assertDatabaseCount('orders', 1);

        // Booking 2 (Customer 2)
        $user2 = $this->customer();
        $this->actingAs($user2)->post(route('cart.add-service'), ['service_id' => $service->id, 'quantity' => 1]);
        $resp2 = $this->actingAs($user2)->post(route('checkout.store'), [
            'booking_start_date' => $targetDate,
            'payment_method' => 'cash',
        ]);
        $resp2->assertRedirect();
        $this->assertDatabaseCount('orders', 2);

        // Booking 3 (Customer 3)
        $user3 = $this->customer();
        $this->actingAs($user3)->post(route('cart.add-service'), ['service_id' => $service->id, 'quantity' => 1]);
        $resp3 = $this->actingAs($user3)->post(route('checkout.store'), [
            'booking_start_date' => $targetDate,
            'payment_method' => 'cash',
        ]);
        $resp3->assertRedirect();
        $this->assertDatabaseCount('orders', 3);

        $this->assertTrue(WorkshopSlot::isDateFull($targetDate));

        // Booking 4 (Customer 4) - Exceeds capacity!
        $user4 = $this->customer();
        $this->actingAs($user4)->post(route('cart.add-service'), ['service_id' => $service->id, 'quantity' => 1]);
        $resp4 = $this->actingAs($user4)->post(route('checkout.store'), [
            'booking_start_date' => $targetDate,
            'payment_method' => 'cash',
        ]);
        $resp4->assertSessionHasErrors('booking_start_date');
        $this->assertDatabaseCount('orders', 3); // Rejected!
    }

    // ==========================================
    // 5. MULTI-DAY: CHECKS ENTIRE RANGE & REJECTS IF MIDDLE DAY CLOSED OR FULL
    // ==========================================

    public function test_multiday_service_checks_entire_range_and_rejects_if_middle_day_closed(): void
    {
        $startDate = now()->addDays(5)->toDateString();

        // 7-day service (Audio Custom Full Mobil Pribadi)
        $service = $this->createService(price: 4500000.0, durationMin: 7, durationMax: 7, dailyCapacity: 1, name: 'Audio Custom Full Pribadi');

        // Middle day (day 3 after start) is marked as shop closure
        $closureDate = now()->addDays(7)->toDateString();
        ShopClosure::create([
            'date' => $closureDate,
            'reason' => 'Libur Toko',
        ]);

        $customer = $this->customer();
        $this->actingAs($customer)->post(route('cart.add-service'), ['service_id' => $service->id, 'quantity' => 1]);

        $response = $this->actingAs($customer)->post(route('checkout.store'), [
            'booking_start_date' => $startDate,
            'payment_method' => 'transfer',
        ]);

        // Validation rejects because day in range is closed
        $response->assertSessionHasErrors('booking_start_date');
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_multiday_service_succeeds_when_entire_period_is_available(): void
    {
        $startDate = now()->addDays(8)->toDateString();
        $expectedEndDate = Carbon::parse($startDate)->addDays(6)->toDateString(); // 7 days total

        $service = $this->createService(price: 5000000.0, durationMin: 7, durationMax: 7, dailyCapacity: 1, name: 'Audio Custom Full Pribadi');

        $customer = $this->customer();
        $this->actingAs($customer)->post(route('cart.add-service'), ['service_id' => $service->id, 'quantity' => 1]);

        $response = $this->actingAs($customer)->post(route('checkout.store'), [
            'booking_start_date' => $startDate,
            'vehicle_type' => 'Mobil Pribadi (Honda CR-V)',
            'workshop_notes' => 'Pemasangan custom box bagasi',
            'payment_method' => 'transfer',
        ]);

        $order = Order::first();
        $this->assertNotNull($order);
        $this->assertNotNull($order->workshopBooking);
        $this->assertEquals($startDate, $order->workshopBooking->start_date->toDateString());
        $this->assertEquals($expectedEndDate, $order->workshopBooking->end_date->toDateString());
        $this->assertEquals(7, $order->workshopBooking->duration_days);
        $this->assertEquals('Audio Custom Full Pribadi', $order->workshopBooking->service_name);
        $this->assertEquals('Mobil Pribadi (Honda CR-V)', $order->workshopBooking->vehicle_type);

        $response->assertRedirect(route('payment.show', $order));

        // Now, another customer trying to book another custom job on any overlapping date is blocked
        $customer2 = $this->customer();
        $this->actingAs($customer2)->post(route('cart.add-service'), ['service_id' => $service->id, 'quantity' => 1]);
        $conflictDate = Carbon::parse($startDate)->addDays(2)->toDateString();
        $respConflict = $this->actingAs($customer2)->post(route('checkout.store'), [
            'booking_start_date' => $conflictDate,
            'payment_method' => 'cash',
        ]);
        $respConflict->assertSessionHasErrors('booking_start_date');
    }

    // ==========================================
    // 6. DIFFERENT WORK TYPES & COMMERCIAL VEHICLE (HIACE)
    // ==========================================

    public function test_commercial_vehicle_duration_calculation(): void
    {
        $startDate = now()->addDays(10)->toDateString();

        // Service: Audio Custom Niaga (14 to 21 days)
        $service = $this->createService(price: 12000000.0, durationMin: 14, durationMax: 21, dailyCapacity: 1, name: 'Audio Custom Mobil Niaga');

        $customer = $this->customer();
        $this->actingAs($customer)->post(route('cart.add-service'), ['service_id' => $service->id, 'quantity' => 1]);

        $response = $this->actingAs($customer)->post(route('checkout.store'), [
            'booking_start_date' => $startDate,
            'vehicle_type' => 'Mobil Niaga (Toyota Hiace Commuter)',
            'workshop_notes' => 'Full audio kabin penumpang & TV motorized plafon',
            'payment_method' => 'cash',
        ]);

        $order = Order::first();
        $this->assertNotNull($order);
        $this->assertNotNull($order->workshopBooking);
        $this->assertEquals(21, $order->workshopBooking->duration_days);
        $this->assertEquals('Mobil Niaga (Toyota Hiace Commuter)', $order->workshopBooking->vehicle_type);
    }

    // ==========================================
    // 7. EXISTING DATA SAFETY WHEN NEW CLOSURE IS ADDED
    // ==========================================

    public function test_adding_shop_closure_does_not_delete_or_break_existing_orders(): void
    {
        $startDate = '2026-11-10';
        $endDate = '2026-11-16';

        $customer = $this->customer();
        $order = Order::create([
            'user_id' => $customer->id,
            'order_number' => 'CT-EXISTING-99',
            'status' => 'pending_payment',
            'subtotal' => 5000000,
            'shipping_cost' => 0,
            'total' => 5000000,
            'requires_shipping' => false,
        ]);

        $booking = WorkshopBooking::create([
            'order_id' => $order->id,
            'service_name' => 'Custom Audio Full',
            'start_date' => $startDate,
            'end_date' => $endDate,
            'booking_date' => $startDate,
            'duration_days' => 7,
            'status' => 'confirmed',
        ]);

        $this->assertFalse($booking->isConflictWithClosure());

        // Admin subsequently marks Nov 12 as shop closure
        $admin = $this->admin();
        $this->actingAs($admin)->post(route('admin.shop-closures.store'), [
            'date' => '2026-11-12',
            'reason' => 'Workshop Maintenance',
        ])->assertRedirect();

        // 1. Order & booking remain completely intact in DB
        $this->assertDatabaseHas('orders', ['id' => $order->id]);
        $this->assertDatabaseHas('workshop_bookings', ['id' => $booking->id]);

        // 2. Booking indicates conflict
        $this->assertTrue($booking->fresh()->isConflictWithClosure());

        // 3. Admin shop closure lists the 1 conflicting booking
        $closure = ShopClosure::where('date', '2026-11-12')->first();
        $this->assertEquals(1, $closure->conflictingBookings()->count());

        $indexResponse = $this->actingAs($admin)->get(route('admin.shop-closures.index'));
        $indexResponse->assertOk();
        $indexResponse->assertSee('1 booking terdaftar');
    }
}
