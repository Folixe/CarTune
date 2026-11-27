<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'pembeli', 'guard_name' => 'web']);
    }

    private function createCustomer(array $attributes = []): User
    {
        $user = User::factory()->create(array_merge([
            'role' => 'pembeli',
            'phone' => '081234567890',
            'address' => 'Jl. Merdeka No. 10',
            'city' => 'Purwokerto',
            'province' => 'Jawa Tengah',
            'postal_code' => '53111',
        ], $attributes));

        $user->assignRole('pembeli');
        return $user;
    }

    private function createAdmin(): User
    {
        $user = User::factory()->create([
            'role' => 'admin',
        ]);
        $user->assignRole('admin');
        return $user;
    }

    public function test_guest_is_redirected_from_profile_page(): void
    {
        $response = $this->get('/profile');
        $response->assertRedirect('/login');
    }

    public function test_admin_is_forbidden_from_customer_profile_page(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->get('/profile');
        $response->assertForbidden();
    }

    public function test_customer_can_view_own_profile(): void
    {
        $customer = $this->createCustomer([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '081234567890',
        ]);

        $response = $this->actingAs($customer)->get('/profile');

        $response->assertOk();
        $response->assertSee('Budi Santoso');
        $response->assertSee('budi@example.com');
        $response->assertSee('081234567890');
        $response->assertSee('id="customer-sidebar"', false);
        $response->assertSee('Dashboard');
        $response->assertDontSee('Catalog');
        $response->assertSee('Layanan');
        $response->assertSee('Cart');
        $response->assertSee('My Orders');
        $response->assertSee('Profile');
        $response->assertSee('Logout');
        $response->assertDontSee('id="address"', false);
        $response->assertDontSee('id="city"', false);
        $response->assertDontSee('id="province"', false);
        $response->assertDontSee('id="postal_code"', false);
    }

    public function test_customer_can_update_profile_information(): void
    {
        $customer = $this->createCustomer();

        $response = $this->actingAs($customer)->put('/profile', [
            'name' => 'Budi Baru',
            'email' => 'budi.baru@example.com',
            'phone' => '+6281298765432',
        ]);

        $response->assertRedirect('/profile');
        $response->assertSessionHas('success', 'Profil berhasil diperbarui.');

        $customer->refresh();
        $this->assertSame('Budi Baru', $customer->name);
        $this->assertSame('budi.baru@example.com', $customer->email);
        $this->assertSame('+6281298765432', $customer->phone);
    }

    public function test_customer_cannot_use_email_already_taken_by_another_user(): void
    {
        $this->createCustomer(['email' => 'taken@example.com']);
        $customer = $this->createCustomer(['email' => 'current@example.com']);

        $response = $this->actingAs($customer)->put('/profile', [
            'name' => 'Current User',
            'email' => 'taken@example.com',
        ]);

        $response->assertSessionHasErrors('email');
        $customer->refresh();
        $this->assertSame('current@example.com', $customer->email);
    }

    public function test_customer_can_save_with_unmodified_email(): void
    {
        $customer = $this->createCustomer(['email' => 'same@example.com']);

        $response = $this->actingAs($customer)->put('/profile', [
            'name' => 'Nama Baru',
            'email' => 'same@example.com',
        ]);

        $response->assertRedirect('/profile');
        $response->assertSessionHasNoErrors();
    }

    public function test_customer_cannot_modify_role_via_profile_update(): void
    {
        $customer = $this->createCustomer();

        $this->actingAs($customer)->put('/profile', [
            'name' => 'Budi Santoso',
            'email' => $customer->email,
            'role' => 'admin',
            'is_admin' => 1,
        ]);

        $customer->refresh();
        $this->assertFalse($customer->isAdmin());
        $this->assertFalse($customer->hasRole('admin'));
        $this->assertTrue($customer->hasRole('pembeli'));
    }

    public function test_customer_can_update_password(): void
    {
        $customer = $this->createCustomer([
            'password' => Hash::make('old-password-123'),
        ]);

        $response = $this->actingAs($customer)->put('/profile/password', [
            'current_password' => 'old-password-123',
            'password' => 'new-secure-password-456',
            'password_confirmation' => 'new-secure-password-456',
        ]);

        $response->assertRedirect('/profile');
        $response->assertSessionHas('success', 'Password berhasil diperbarui.');

        $customer->refresh();
        $this->assertTrue(Hash::check('new-secure-password-456', $customer->password));
    }

    public function test_customer_cannot_update_password_with_wrong_current_password(): void
    {
        $customer = $this->createCustomer([
            'password' => Hash::make('correct-password-123'),
        ]);

        $response = $this->actingAs($customer)->put('/profile/password', [
            'current_password' => 'wrong-password',
            'password' => 'new-secure-password-456',
            'password_confirmation' => 'new-secure-password-456',
        ]);

        $response->assertSessionHasErrors('current_password');

        $customer->refresh();
        $this->assertTrue(Hash::check('correct-password-123', $customer->password));
    }

    public function test_profile_update_does_not_mutate_historical_order_shipping_address(): void
    {
        $customer = $this->createCustomer([
            'name' => 'Customer Awal',
            'phone' => '0811111111',
            'address' => 'Jl. Alamat Lama No. 1',
            'city' => 'Purwokerto',
            'postal_code' => '53111',
        ]);

        $order = Order::create([
            'user_id' => $customer->id,
            'order_number' => 'CT-TEST-0001',
            'status' => 'pending_payment',
            'subtotal' => 100000,
            'shipping_cost' => 0,
            'total' => 100000,
            'requires_shipping' => true,
            'shipping_name' => 'Penerima Order Lama',
            'shipping_phone' => '0811111111',
            'shipping_address' => 'Jl. Alamat Lama No. 1',
            'shipping_city' => 'Purwokerto',
            'shipping_postal_code' => '53111',
        ]);

        // Customer updates profile
        $this->actingAs($customer)->put('/profile', [
            'name' => 'Customer Baru',
            'email' => $customer->email,
            'phone' => '0899999999',
        ]);

        // Assert customer profile updated
        $customer->refresh();
        $this->assertSame('Customer Baru', $customer->name);
        $this->assertSame('0899999999', $customer->phone);

        // Assert historical order remained untouched
        $order->refresh();
        $this->assertSame('Penerima Order Lama', $order->shipping_name);
        $this->assertSame('0811111111', $order->shipping_phone);
        $this->assertSame('Jl. Alamat Lama No. 1', $order->shipping_address);
        $this->assertSame('Purwokerto', $order->shipping_city);
        $this->assertSame('53111', $order->shipping_postal_code);
    }
}
