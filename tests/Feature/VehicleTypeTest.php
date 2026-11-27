<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use App\Models\VehicleType;
use App\Models\WorkshopBooking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VehicleTypeTest extends TestCase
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

    public function test_admin_can_crud_and_toggle_vehicle_types(): void
    {
        $this->actingAs($this->admin);

        // 1. View Index
        $response = $this->get(route('admin.vehicle-types.index'));
        $response->assertOk();
        $response->assertSee('Tipe Kendaraan');

        // 2. Create
        $response = $this->post(route('admin.vehicle-types.store'), [
            'name' => 'SUV Premium',
            'description' => 'Contoh: BMW X5, Land Cruiser',
            'is_active' => '1',
        ]);
        $response->assertRedirect(route('admin.vehicle-types.index'));
        $this->assertDatabaseHas('vehicle_types', [
            'name' => 'SUV Premium',
            'slug' => 'suv-premium',
            'is_active' => true,
        ]);

        $vt = VehicleType::where('name', 'SUV Premium')->first();

        // 3. Edit
        $response = $this->put(route('admin.vehicle-types.update', $vt), [
            'name' => 'SUV Premium & Luxury',
            'description' => 'Contoh: BMW X5, Mercedes GLE',
            'is_active' => '1',
        ]);
        $response->assertRedirect(route('admin.vehicle-types.index'));
        $this->assertDatabaseHas('vehicle_types', [
            'id' => $vt->id,
            'name' => 'SUV Premium & Luxury',
        ]);

        // 4. Toggle Active
        $response = $this->patch(route('admin.vehicle-types.toggle', $vt));
        $response->assertRedirect(route('admin.vehicle-types.index'));
        $this->assertDatabaseHas('vehicle_types', [
            'id' => $vt->id,
            'is_active' => false,
        ]);

        // 5. Delete
        $response = $this->delete(route('admin.vehicle-types.destroy', $vt));
        $response->assertRedirect(route('admin.vehicle-types.index'));
        $this->assertDatabaseMissing('vehicle_types', [
            'id' => $vt->id,
        ]);
    }

    public function test_customer_cannot_access_vehicle_types_admin(): void
    {
        $vt = VehicleType::create([
            'name' => 'Mobil Kompak',
            'slug' => 'mobil-kompak',
            'is_active' => true,
        ]);

        // Guest redirected to login
        $this->get(route('admin.vehicle-types.index'))->assertRedirect(route('login'));
        $this->post(route('admin.vehicle-types.store'), ['name' => 'Test'])->assertRedirect(route('login'));

        // Customer forbidden (403)
        $this->actingAs($this->customer);
        $this->get(route('admin.vehicle-types.index'))->assertForbidden();
        $this->post(route('admin.vehicle-types.store'), ['name' => 'Hacker'])->assertForbidden();
        $this->patch(route('admin.vehicle-types.toggle', $vt))->assertForbidden();
        $this->delete(route('admin.vehicle-types.destroy', $vt))->assertForbidden();
    }

    public function test_vehicle_type_with_past_bookings_is_deactivated_instead_of_hard_deleted(): void
    {
        $this->actingAs($this->admin);

        $vt = VehicleType::create([
            'name' => 'Toyota Hiace Commuter',
            'slug' => 'toyota-hiace-commuter',
            'description' => 'Minibus komersial 14 penumpang',
            'is_active' => true,
        ]);

        $order = Order::create([
            'user_id' => $this->customer->id,
            'order_number' => 'ORD-TEST-VT',
            'status' => 'pending_payment',
            'subtotal' => 1000000,
            'total' => 1000000,
        ]);

        WorkshopBooking::create([
            'order_id' => $order->id,
            'booking_date' => now()->toDateString(),
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(7)->toDateString(),
            'vehicle_type' => 'Toyota Hiace Commuter',
            'service_name' => 'Audio Custom',
            'duration_days' => 7,
            'status' => 'confirmed',
        ]);

        // Delete request by admin
        $response = $this->delete(route('admin.vehicle-types.destroy', $vt));
        $response->assertRedirect(route('admin.vehicle-types.index'));
        $response->assertSessionHas('info');

        // Record must still exist in DB, but with is_active = false
        $this->assertDatabaseHas('vehicle_types', [
            'id' => $vt->id,
            'name' => 'Toyota Hiace Commuter',
            'is_active' => false,
        ]);

        // Booking record preserves snapshot
        $booking = WorkshopBooking::where('order_id', $order->id)->first();
        $this->assertEquals('Toyota Hiace Commuter', $booking->vehicle_type);
    }
}
