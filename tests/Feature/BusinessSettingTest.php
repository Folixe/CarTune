<?php

namespace Tests\Feature;

use App\Models\BusinessSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BusinessSettingTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $customer;

    protected function setUp(): void
    {
        parent::setUp();

        BusinessSetting::clearCache();

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->customer = User::factory()->create(['role' => 'customer']);
    }

    public function test_admin_can_view_and_update_business_settings(): void
    {
        $this->actingAs($this->admin);

        $response = $this->get(route('admin.settings.index'));
        $response->assertOk();
        $response->assertSee('Pengaturan Toko');

        $response = $this->post(route('admin.settings.update'), [
            'shop_name' => 'SCA Audio Workshop Pro',
            'shop_tagline' => 'Spesialis Audio Purwokerto Terbaik',
            'whatsapp_number' => '089988776655',
            'phone_number' => '(0281) 987654',
            'address' => 'Jl. Jenderal Sudirman No. 123, Purwokerto',
            'latitude' => '-7.424350',
            'longitude' => '109.230140',
            'operating_hours' => 'Selasa – Minggu: 09:00 – 18:00 WIB',
            'hero_title' => 'Solusi Custom Audio Mobil Berkelas di Purwokerto',
            'hero_subtitle' => 'Pemasangan rapi standar kontes dengan teknisi berpengalaman belasan tahun.',
            'about_summary' => 'Workshop terkemuka spesialis setting DSP dan instalasi subwoofer.',
            'instagram_url' => 'https://instagram.com/scaaudio_official',
            'maps_url' => 'https://maps.google.com/?q=scaaudio',
        ]);

        $response->assertRedirect(route('admin.settings.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('business_settings', [
            'key' => 'shop_name',
            'value' => 'SCA Audio Workshop Pro',
        ]);
        $this->assertDatabaseHas('business_settings', [
            'key' => 'whatsapp_number',
            'value' => '089988776655',
        ]);
        $this->assertDatabaseHas('business_settings', [
            'key' => 'latitude',
            'value' => '-7.424350',
        ]);
        $this->assertDatabaseHas('business_settings', [
            'key' => 'longitude',
            'value' => '109.230140',
        ]);

        // Verify that public home page reflects the updated settings and map
        BusinessSetting::clearCache();
        $homeResponse = $this->get(route('home'));
        $homeResponse->assertOk();
        $homeResponse->assertSee('SCA Audio Workshop Pro');
        $homeResponse->assertSee('Solusi Custom Audio Mobil Berkelas di Purwokerto');
        $homeResponse->assertSee('089988776655');

        // Map section assertions
        $homeResponse->assertSee('Kunjungi bengkel SCA Audio');
        $homeResponse->assertSee('Temukan lokasi bengkel SCA Audio Purwokerto.');
        $homeResponse->assertSee('id="workshop-map"', false);
        $homeResponse->assertSee('leaflet.css');
        $homeResponse->assertSee('leaflet.js');
        $homeResponse->assertSee('Buka di Google Maps');
        $homeResponse->assertSee('https://maps.google.com/?q=scaaudio');
    }

    public function test_coordinates_validation_rejects_invalid_values(): void
    {
        $this->actingAs($this->admin);

        // Latitude > 90
        $response1 = $this->post(route('admin.settings.update'), [
            'shop_name' => 'Valid Name',
            'latitude' => 95.5,
            'longitude' => 109.2,
        ]);
        $response1->assertSessionHasErrors(['latitude']);

        // Latitude < -90
        $response2 = $this->post(route('admin.settings.update'), [
            'shop_name' => 'Valid Name',
            'latitude' => -95.5,
            'longitude' => 109.2,
        ]);
        $response2->assertSessionHasErrors(['latitude']);

        // Longitude > 180
        $response3 = $this->post(route('admin.settings.update'), [
            'shop_name' => 'Valid Name',
            'latitude' => -7.4,
            'longitude' => 190.5,
        ]);
        $response3->assertSessionHasErrors(['longitude']);

        // Non-numeric
        $response4 = $this->post(route('admin.settings.update'), [
            'shop_name' => 'Valid Name',
            'latitude' => 'invalid-lat',
            'longitude' => 'invalid-lng',
        ]);
        $response4->assertSessionHasErrors(['latitude', 'longitude']);
    }

    public function test_landing_page_shows_fallback_when_coordinates_not_configured(): void
    {
        // No coordinates seeded
        $response = $this->get(route('home'));
        $response->assertOk();

        $response->assertSee('Kunjungi bengkel SCA Audio');
        $response->assertSee('Temukan lokasi bengkel SCA Audio Purwokerto.');
        $response->assertSee('Lokasi bengkel belum tersedia.');
        $response->assertDontSee('id="workshop-map"', false);
        $response->assertDontSee('leaflet.css');
        $response->assertDontSee('leaflet.js');
    }

    public function test_customer_cannot_access_settings_admin(): void
    {
        // Guest
        $this->get(route('admin.settings.index'))->assertRedirect(route('login'));
        $this->post(route('admin.settings.update'), ['shop_name' => 'Hacked'])->assertRedirect(route('login'));

        // Customer
        $this->actingAs($this->customer);
        $this->get(route('admin.settings.index'))->assertForbidden();
        $this->post(route('admin.settings.update'), ['shop_name' => 'Hacked'])->assertForbidden();
    }
}
