<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_landing_page_does_not_display_cart_link_for_guests(): void
    {
        $response = $this->get('/');
        $response->assertOk();

        // Public navbar links are present
        $response->assertDontSee('Katalog');
        $response->assertSee('Layanan');
        $response->assertDontSee('Sound Lab');
        $response->assertSee('Galeri');
        $response->assertSee('Masuk');

        // Cart link and navigation is NOT present for guests
        $response->assertDontSee('Keranjang');
        $response->assertDontSee(route('cart.index'));
        $response->assertDontSee('aria-label="Keranjang"', false);
    }

    public function test_buyer_sidebar_preserves_cart_link(): void
    {
        \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'pembeli']);
        $customer = \App\Models\User::factory()->create();
        $customer->assignRole('pembeli');

        $response = $this->actingAs($customer)->get(route('dashboard'));
        $response->assertOk();

        // Customer sidebar retains Cart
        $response->assertSee('Cart');
        $response->assertSee(route('cart.index'));
    }
}
