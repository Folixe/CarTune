<?php

namespace Tests\Feature;

use App\Models\CustomOrderDetail;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomInstallationEstimateTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, mixed>
     */
    private function requestData(): array
    {
        return [
            'customer_name' => 'Pelanggan Audio',
            'customer_phone' => '08123456789',
            'vehicle_brand' => 'Toyota',
            'vehicle_model' => 'Innova',
            'vehicle_year' => 2022,
            'vehicle_type' => 'mobil_pribadi',
            'custom_type' => 'upgrade_audio',
            'description' => 'Pasang speaker 2 pintu, subwoofer 1 unit, dan power amplifier',
            'install_supplies_own' => '1',
            'install_component_tier' => 'mid',
            'install_speaker_pairs' => 1,
            'install_subwoofer_count' => 1,
            'install_has_amplifier' => '1',
            'install_has_head_unit' => '0',
            'install_has_dsp' => '0',
            'install_damping_scope' => 'none',
            'install_area_m2' => null,
            'install_interior_design' => 'none',
        ];
    }

    public function test_preview_and_order_save_installation_estimate_without_creating_bill(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/custom-request')
            ->assertOk()
            ->assertSee('Hitung estimasi pemasangan');

        $input = $this->requestData();
        // Own hardware: goods = 0, labor = Speaker (250k..287.5k) + Sub & Amp (450k..550k) + Material (150k..450k) = 850k..1.287.5k
        $preview = $this->postJson('/custom-request/estimasi-pemasangan', $input)
            ->assertOk()
            ->assertJsonPath('estimate.kind', 'tariff')
            ->assertJsonPath('estimate.goods_low', 0)
            ->assertJsonPath('estimate.labor_low', 850000)
            ->assertJsonPath('estimate.low', 850000)
            ->assertJsonPath('estimate.high', 1287500)
            ->assertJsonMissingPath('estimate.duration_minutes');

        $this->assertDatabaseCount('orders', 0);

        $this->post('/custom-request', $input + ['install_estimate_token' => $preview->json('token'), 'total' => 999999])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $order = Order::firstOrFail();
        $this->assertSame($preview->json('estimate'), $order->customDetail->install_estimate);
        $this->assertEquals(0, $order->total);
        $this->assertDatabaseCount('payments', 0);

        $this->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee('Rp850.000');
    }

    public function test_workshop_goods_area_and_interior_design_are_calculated_separately(): void
    {
        $this->actingAs(User::factory()->create());

        $input = array_replace($this->requestData(), [
            'custom_type' => 'custom_interior',
            'install_supplies_own' => '0',
            'install_component_tier' => 'mid',
            'install_speaker_pairs' => 0,
            'install_subwoofer_count' => 1,
            'install_has_amplifier' => '0',
            'install_damping_scope' => 'none',
            'install_area_m2' => 2.0,
            'install_interior_design' => 'cosmetic_trunk',
        ]);

        // Goods: Mid Sub (1.65M..1.95M) + Damping 2m2 (370k..520k) = 2.02M..2.47M
        // Labor: Sub (250k..325k) + Damping 2m2 (400k..550k) + Cosmetic trunk (1.5M..3.0M) + Wiring (150k..450k) = 2.3M..4.325M
        // Total: 4.32M..6.795M
        $this->postJson('/custom-request/estimasi-pemasangan', $input)
            ->assertOk()
            ->assertJsonPath('estimate.kind', 'tariff')
            ->assertJsonPath('estimate.goods_low', 2020000)
            ->assertJsonPath('estimate.goods_high', 2470000)
            ->assertJsonPath('estimate.labor_low', 2300000)
            ->assertJsonPath('estimate.labor_high', 4325000)
            ->assertJsonPath('estimate.low', 4320000)
            ->assertJsonPath('estimate.high', 6795000);
    }

    public function test_changed_specification_or_forged_token_falls_back_to_review(): void
    {
        $this->actingAs(User::factory()->create());
        $input = $this->requestData();
        $token = $this->postJson('/custom-request/estimasi-pemasangan', $input)->json('token');

        $changed = $input;
        $changed['install_has_dsp'] = '1';

        foreach ([$token, 'invalid-token'] as $submittedToken) {
            $this->post('/custom-request', $changed + ['install_estimate_token' => $submittedToken])
                ->assertSessionHasNoErrors();

            $detail = CustomOrderDetail::latest('id')->firstOrFail();
            $this->assertSame('review', $detail->install_estimate['kind']);
            $this->assertArrayNotHasKey('low', $detail->install_estimate);
        }
    }

    public function test_commercial_vehicle_applies_surcharge_and_empty_components_require_review(): void
    {
        $this->actingAs(User::factory()->create());

        $commercial = array_replace($this->requestData(), [
            'vehicle_type' => 'mobil_niaga',
            'custom_type' => 'soundproofing',
            'install_speaker_pairs' => 0,
            'install_subwoofer_count' => 0,
            'install_has_amplifier' => '0',
            'install_damping_scope' => 'full_cabin',
        ]);

        // Full cabin damping 900k..1.15M + 15%..25% niaga surcharge (135k..288k) = 1.035M..1.438M
        $this->postJson('/custom-request/estimasi-pemasangan', $commercial)
            ->assertOk()
            ->assertJsonPath('estimate.kind', 'tariff')
            ->assertJsonPath('estimate.low', 1035000)
            ->assertJsonPath('estimate.high', 1438000);

        $empty = array_replace($this->requestData(), [
            'install_speaker_pairs' => 0,
            'install_subwoofer_count' => 0,
            'install_has_amplifier' => '0',
        ]);

        $this->postJson('/custom-request/estimasi-pemasangan', $empty)
            ->assertOk()
            ->assertJsonPath('estimate.kind', 'review')
            ->assertJsonMissingPath('estimate.low');
    }

    public function test_guest_and_admin_cannot_request_installation_estimate(): void
    {
        $this->postJson('/custom-request/estimasi-pemasangan', $this->requestData())->assertUnauthorized();

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->postJson('/custom-request/estimasi-pemasangan', $this->requestData())
            ->assertForbidden();
    }

    public function test_expanded_custom_options_and_services_customizer_studio_work(): void
    {
        $this->get('/services')
            ->assertOk()
            ->assertSee('STUDIO KUSTOMISASI')
            ->assertSee('Tuning DSP & RTA')
            ->assertSee('Kamera 360 & Ambient');

        $this->actingAs(User::factory()->create());

        $input = array_replace($this->requestData(), [
            'custom_type' => 'aksesori_kamera',
            'install_supplies_own' => '0',
            'install_component_tier' => 'mid',
            'install_sound_character' => 'sq',
            'install_speaker_pairs' => 0,
            'install_subwoofer_count' => 0,
            'install_has_amplifier' => '0',
            'install_has_camera_360' => '1',
            'install_has_dashcam' => '1',
            'install_has_ambient_light' => '1',
            'install_damping_scope' => 'floor_roof',
            'install_interior_design' => 'pilar_3way',
        ]);

        $preview = $this->postJson('/custom-request/estimasi-pemasangan', $input)
            ->assertOk()
            ->assertJsonPath('estimate.kind', 'tariff')
            ->assertJsonPath('estimate.spec.sound_character', 'sq')
            ->assertJsonPath('estimate.spec.has_camera_360', true)
            ->assertJsonPath('estimate.spec.has_dashcam', true)
            ->assertJsonPath('estimate.spec.has_ambient_light', true);

        $this->post('/custom-request', $input + ['install_estimate_token' => $preview->json('token')])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $order = Order::latest('id')->firstOrFail();
        $this->assertSame('aksesori_kamera', $order->customDetail->custom_type);
        $this->assertSame($preview->json('estimate'), $order->customDetail->install_estimate);
    }
}
