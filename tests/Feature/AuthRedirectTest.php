<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AuthRedirectTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $customer;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'pembeli', 'guard_name' => 'web']);

        $this->admin = User::factory()->create([
            'email' => 'admin@cartune.com',
        ]);
        $this->admin->assignRole('admin');

        $this->customer = User::factory()->create([
            'email' => 'budi@example.com',
        ]);
        $this->customer->assignRole('pembeli');
    }

    public function test_guest_can_access_landing_page(): void
    {
        $response = $this->get('/');
        $response->assertOk();
        $response->assertSee('CarTune SCA');
    }

    public function test_guest_is_redirected_from_customer_dashboard(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_guest_is_redirected_from_admin_dashboard(): void
    {
        $response = $this->get('/admin/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_guest_and_customer_can_access_services(): void
    {
        $guestResponse = $this->get('/services');
        $guestResponse->assertOk();

        $customerResponse = $this->actingAs($this->customer)->get('/services');
        $customerResponse->assertOk();

        $legacyResponse = $this->get('/catalog');
        $legacyResponse->assertRedirect('/services');
    }

    public function test_pembeli_login_redirects_to_customer_dashboard(): void
    {
        $response = $this->post('/login', [
            'email' => 'budi@example.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard'));
    }

    public function test_admin_login_redirects_to_admin_dashboard(): void
    {
        $response = $this->post('/login', [
            'email' => 'admin@cartune.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_pembeli_registration_redirects_to_customer_dashboard(): void
    {
        $response = $this->post('/register', [
            'name' => 'New Customer',
            'email' => 'newcustomer@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertRedirect(route('dashboard'));

        $user = User::where('email', 'newcustomer@example.com')->first();
        $this->assertNotNull($user);
        $this->assertTrue($user->hasRole('pembeli'));
    }

    public function test_pembeli_can_access_customer_dashboard(): void
    {
        $response = $this->actingAs($this->customer)->get('/dashboard');
        $response->assertOk();
        $response->assertSee('Area Pembeli CarTune SCA');
        $response->assertSee($this->customer->name);
    }

    public function test_pembeli_cannot_access_admin_dashboard(): void
    {
        $response = $this->actingAs($this->customer)->get('/admin/dashboard');
        $response->assertForbidden();
    }

    public function test_admin_cannot_access_customer_dashboard(): void
    {
        $response = $this->actingAs($this->admin)->get('/dashboard');
        $response->assertForbidden();
    }

    public function test_logout_redirects_to_public_landing_page(): void
    {
        $response = $this->actingAs($this->customer)->post('/logout');
        $response->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_authenticated_users_are_redirected_when_accessing_login(): void
    {
        $customerResp = $this->actingAs($this->customer)->get('/login');
        $customerResp->assertRedirect(route('dashboard'));

        $adminResp = $this->actingAs($this->admin)->get('/login');
        $adminResp->assertRedirect(route('admin.dashboard'));
    }
}
