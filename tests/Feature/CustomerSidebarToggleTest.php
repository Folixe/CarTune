<?php

namespace Tests\Feature;

use App\Models\BusinessSetting;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CustomerSidebarToggleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        BusinessSetting::clearCache();
        Role::firstOrCreate(['name' => 'pembeli']);
        Role::firstOrCreate(['name' => 'admin']);
    }

    private function customer(): User
    {
        $user = User::factory()->create();
        $user->assignRole('pembeli');

        return $user;
    }

    public function test_customer_dashboard_renders_sidebar_toggle_button_and_elements(): void
    {
        $customer = $this->customer();

        $response = $this->actingAs($customer)->get(route('dashboard'));

        $response->assertOk();

        // 1. Sidebar Toggle Button exists with accessibility attributes
        $response->assertSee('id="customer-sidebar-toggle"', false);
        $response->assertSee('aria-label="Toggle Menu Navigasi"', false);
        $response->assertSee('aria-expanded="true"', false);
        $response->assertSee('onclick="toggleCustomerSidebar()"', false);

        // 2. Both menu and collapse SVG icons exist
        $response->assertSee('id="sidebar-icon-menu"', false);
        $response->assertSee('id="sidebar-icon-collapse"', false);

        // 3. Sidebar element and main content container have targeted IDs
        $response->assertSee('id="customer-sidebar"', false);
        $response->assertSee('id="customer-main-content"', false);
        $response->assertSee('id="customer-sidebar-overlay"', false);

        // 4. LocalStorage persistence script and desktop CSS rules are rendered in head
        $response->assertSee("localStorage.getItem('cartune_customer_sidebar')", false);
        $response->assertSee('html.customer-sidebar-collapsed #customer-sidebar', false);
        $response->assertSee('html.customer-sidebar-collapsed #customer-main-content', false);

        // 5. All standard customer sidebar menu items are present
        $response->assertSee('Menu Pembeli');
        $response->assertSee('Dashboard');
        $response->assertDontSee('Catalog');
        $response->assertSee('Layanan');
        $response->assertSee('Cart');
        $response->assertSee('My Orders');
        $response->assertSee('Profile');
        $response->assertSee('Logout');
    }

    public function test_all_customer_pages_use_shared_collapsible_sidebar(): void
    {
        $customer = $this->customer();

        $service = Service::create([
            'name' => 'Instalasi speaker', 'slug' => 'instalasi-speaker', 'price' => 250000,
            'pricing_type' => 'fixed', 'is_active' => true,
        ]);
        $this->actingAs($customer)->post(route('cart.add-service'), [
            'service_id' => $service->id, 'quantity' => 1,
        ])->assertRedirect(route('cart.index'));

        $routesToTest = [
            route('dashboard'),
            route('services.index'),
            route('cart.index'),
            route('checkout.index'),
            route('orders.index'),
            route('profile'),
            route('gallery.index'),
        ];

        foreach ($routesToTest as $url) {
            $response = $this->actingAs($customer)->get($url);
            $response->assertOk();
            $response->assertSee('id="customer-sidebar-toggle"', false);
            $response->assertSee('id="customer-sidebar"', false);
            $response->assertSee('id="customer-main-content"', false);
            $response->assertSee("localStorage.getItem('cartune_customer_sidebar')", false);
        }
    }
}
