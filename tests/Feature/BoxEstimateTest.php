<?php

namespace Tests\Feature;

use App\Models\CustomOrderDetail;
use App\Models\Order;
use App\Models\User;
use App\Services\BoxPriceEstimator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class BoxEstimateTest extends TestCase
{
    use RefreshDatabase;

    private function requestData(): array
    {
        return ['customer_name' => 'Pelanggan', 'customer_phone' => '08123456789',
            'vehicle_brand' => 'Daihatsu', 'vehicle_model' => 'Sigra', 'vehicle_type' => 'mobil_pribadi',
            'custom_type' => 'boks_subwoofer', 'description' => 'Satu boks subwoofer bagasi', 'box_scope' => 'model',
            'box_size' => 12, 'box_design' => 'bebas', 'box_finish' => 'bebas'];
    }

    public function test_preview_and_order_share_the_server_estimate_without_creating_a_bill(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get('/custom-request?jenis=boks_subwoofer')->assertOk()->assertSee('Cek estimasi biaya');
        $input = $this->requestData();
        $preview = $this->postJson('/custom-request/estimasi-boks', $input)->assertOk()
            ->assertJsonPath('estimate.low', 340000)->assertJsonPath('estimate.high', 380000)
            ->assertJsonPath('estimate.point', 360000)->assertJsonPath('estimate.count', 2);
        $this->assertDatabaseCount('orders', 0);
        $this->post('/custom-request', $input + ['estimate_token' => $preview->json('token'), 'total' => 1000])
            ->assertSessionHasNoErrors()->assertRedirect();
        $order = Order::firstOrFail();
        $this->assertSame($preview->json('estimate'), $order->customDetail->box_estimate);
        $this->assertEquals(0, $order->total);
        $this->assertDatabaseCount('payments', 0);
        $this->get(route('orders.show', $order))->assertOk()->assertSee('Rp340.000');
    }

    public function test_changed_specification_and_forged_preview_are_never_attached_as_prices(): void
    {
        $this->actingAs(User::factory()->create());
        $input = $this->requestData();
        $token = $this->postJson('/custom-request/estimasi-boks', $input)->json('token');
        $input['box_size'] = 10;
        foreach ([$token, 'bogus'] as $tokenToSubmit) {
            $this->post('/custom-request', $input + ['estimate_token' => $tokenToSubmit])->assertSessionHasNoErrors();
            $detail = CustomOrderDetail::latest('id')->firstOrFail();
            $this->assertSame('review', $detail->box_estimate['kind']);
            $this->assertArrayNotHasKey('low', $detail->box_estimate);
        }
    }

    public function test_general_guidance_material_and_no_comparable_listing(): void
    {
        $this->actingAs(User::factory()->create());
        $input = array_replace($this->requestData(), ['box_scope' => 'custom', 'box_width' => 50, 'box_height' => 30, 'box_depth' => 30]);
        $this->postJson('/custom-request/estimasi-boks', $input)->assertOk()->assertJsonPath('estimate.kind', 'guide')
            ->assertJsonPath('estimate.material.area_m2', 0.78)->assertJsonPath('estimate.low', 500000);
        unset($input['box_height']);
        $this->postJson('/custom-request/estimasi-boks', $input)->assertUnprocessable()->assertJsonValidationErrors('box_height');
        $input = array_replace($this->requestData(), ['vehicle_model' => 'Brio']);
        $this->postJson('/custom-request/estimasi-boks', $input)->assertOk()->assertJsonPath('estimate.kind', 'review')->assertJsonMissingPath('estimate.low');
    }

    public function test_other_custom_requests_keep_the_manual_submission_flow(): void
    {
        $this->actingAs(User::factory()->create());
        $input = array_replace($this->requestData(), ['custom_type' => 'soundproofing']);
        $this->post('/custom-request', $input)->assertSessionHasNoErrors()->assertRedirect();
        $this->assertNull(CustomOrderDetail::firstOrFail()->box_estimate);
    }

    public function test_guest_and_admin_cannot_request_customer_estimates(): void
    {
        $this->postJson('/custom-request/estimasi-boks', $this->requestData())->assertUnauthorized();
        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->postJson('/custom-request/estimasi-boks', $this->requestData())->assertForbidden();
    }

    public function test_verified_jobs_can_retrain_the_custom_price_model(): void
    {
        $buyer = User::factory()->create();
        $admin = User::factory()->create();
        $admin->assignRole(Role::findOrCreate('admin'));
        $input = array_replace($this->requestData(), ['box_scope' => 'custom', 'box_finish' => 'karpet', 'box_design' => 'sealed']);
        foreach ([700000, 820000, 900000] as $price) {
            $this->actingAs($buyer)->post('/custom-request', $input)->assertSessionHasNoErrors();
            $order = Order::latest('id')->firstOrFail();
            $route = route('admin.orders.box-price', $order);
            $record = ['settled_price' => $price, 'agreed_on' => today()->toDateString(), 'actual_design' => 'sealed', 'actual_finish' => 'karpet', 'box_only_confirmed' => '1'];
            $this->put($route, $record)->assertForbidden();
            $this->actingAs($admin)->put($route, $record)->assertUnprocessable();
            $order->update(['status' => 'completed']);
            $this->get(route('admin.orders.show', $order))->assertOk()->assertSee('Harga aktual untuk pelatihan');
            $this->put($route, $record)->assertSessionHasNoErrors()->assertRedirect();
            $this->assertEquals(0, $order->fresh()->total);
        }

        $output = tempnam(sys_get_temp_dir(), 'cartune-test-');
        try {
            $this->assertSame(0, Artisan::call('cartune:train-box-estimator', ['--from-orders' => true, '--output' => $output]), Artisan::output());
            $trained = json_decode(file_get_contents($output), true, flags: JSON_THROW_ON_ERROR);
            $this->assertSame(3, $trained['transaction_count']);
            $this->assertSame(820000, $trained['groups']['transactions']['sigra|12|sealed|karpet']['point']);
            $this->assertSame(0, $trained['workshop_evaluation']['predicted']);
            $estimate = (new BoxPriceEstimator($output))->estimate($input);
            $this->assertSame('workshop', $estimate['kind']);
            $this->assertSame([700000, 820000, 900000], [$estimate['low'], $estimate['point'], $estimate['high']]);
        } finally {
            unlink($output);
        }
    }

    public function test_configured_tariffs_compute_once_and_training_failure_preserves_the_model(): void
    {
        $rates = tempnam(sys_get_temp_dir(), 'cartune-rates-');
        $output = tempnam(sys_get_temp_dir(), 'cartune-model-');
        $commands = ['--rates' => $rates, '--output' => $output];
        try {
            file_put_contents($rates, "kode,satuan,minimum_idr,maksimum_idr,sumber\nmdf_18mm,lembar_122x244,297680,297680,Fixture\nfabrikasi_sealed,boks,200000,300000,Fixture\nfinishing_karpet,m2,50000,50000,Fixture\n");
            $this->assertSame(0, Artisan::call('cartune:train-box-estimator', $commands));
            $input = array_replace($this->requestData(), ['box_scope' => 'custom', 'box_design' => 'sealed', 'box_finish' => 'karpet', 'box_width' => 50, 'box_height' => 30, 'box_depth' => 30]);
            $result = (new BoxPriceEstimator($output))->estimate($input);
            $this->assertSame('tariff', $result['kind']);
            $this->assertSame(317000, $result['low']);
            $this->assertSame(417000, $result['high']);
            $old = file_get_contents($output);
            file_put_contents($rates, "kode,satuan,minimum_idr,maksimum_idr,sumber\nfabrikasi_sealed,boks,200000,100000,Fixture\n");
            $this->assertSame(1, Artisan::call('cartune:train-box-estimator', $commands));
            $this->assertSame($old,file_get_contents($output));
        } finally {
            unlink($rates);
            unlink($output);
        }
    }
}
