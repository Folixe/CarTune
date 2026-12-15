<?php

namespace Tests\Feature;

use App\Models\CustomOrderDetail;
use App\Models\CustomOrderQuote;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CustomOrderQuoteTest extends TestCase
{
    use RefreshDatabase;

    private function createCustomOrder(User $buyer): Order
    {
        $order = Order::create([
            'user_id' => $buyer->id,
            'order_number' => 'CT-TEST-'.uniqid(),
            'order_type' => 'custom',
            'status' => 'pending',
            'subtotal' => 0,
            'shipping_cost' => 0,
            'total' => 0,
            'requires_shipping' => false,
            'shipping_name' => $buyer->name,
            'shipping_phone' => '08123456789',
        ]);

        CustomOrderDetail::create([
            'order_id' => $order->id,
            'vehicle_brand' => 'Toyota',
            'vehicle_model' => 'Innova',
            'vehicle_year' => 2022,
            'vehicle_type' => 'mobil_pribadi',
            'custom_type' => 'upgrade_audio',
            'description' => 'Upgrade speaker pintu dan subwoofer',
            'budget_range' => '3m_5m',
        ]);

        return $order;
    }

    public function test_custom_order_payment_is_blocked_before_quote_is_accepted(): void
    {
        $buyer = User::factory()->create();
        $order = $this->createCustomOrder($buyer);

        $this->actingAs($buyer)
            ->get(route('payment.show', $order))
            ->assertRedirect(route('orders.show', $order));

        $this->assertDatabaseCount('payments', 0);

        $this->actingAs($buyer)
            ->patch(route('payment.method', $order), ['payment_method' => 'cash'])
            ->assertRedirect(route('orders.show', $order));

        $this->assertDatabaseCount('payments', 0);
    }

    public function test_admin_sends_quote_customer_rejects_and_accepts_revision_then_payment_unlocks(): void
    {
        $buyer = User::factory()->create();
        $otherUser = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);
        $admin->assignRole(Role::findOrCreate('admin'));

        $order = $this->createCustomOrder($buyer);

        $this->actingAs($admin)->post(route('admin.orders.quotes.store', $order), [
            'amount' => 1500000, 'scope_summary' => 'Instalasi speaker',
        ])->assertSessionHasErrors('estimated_work_days');
        $this->assertDatabaseCount('custom_order_quotes', 0);

        // 1. Admin sends quote revision 1
        $this->actingAs($admin)
            ->post(route('admin.orders.quotes.store', $order), [
                'amount' => 1500000,
                'scope_summary' => 'Instalasi speaker 2 pintu + subwoofer + kabel',
                'estimated_work_days' => 3,
            ])
            ->assertRedirect(route('admin.orders.show', $order));

        $quote1 = CustomOrderQuote::firstOrFail();
        $this->assertSame(1, $quote1->revision);
        $this->assertSame('sent', $quote1->status);
        $this->assertEquals(0, $order->fresh()->total);

        $this->actingAs($buyer)->get(route('orders.show', $order))->assertSee('3 hari kerja');

        // Other user cannot accept/reject
        $this->actingAs($otherUser)
            ->post(route('orders.quotes.accept', [$order, $quote1]))
            ->assertForbidden();

        // 2. Customer rejects revision 1 with note
        $this->actingAs($buyer)
            ->post(route('orders.quotes.reject', [$order, $quote1]), [
                'customer_notes' => 'Mohon sesuaikan tanpa kabel power baru',
            ])
            ->assertRedirect(route('orders.show', $order));

        $this->assertSame('rejected', $quote1->fresh()->status);
        $this->assertEquals(0, $order->fresh()->total);

        // 3. Admin sends quote revision 2
        $this->actingAs($admin)
            ->post(route('admin.orders.quotes.store', $order), [
                'amount' => 1250000,
                'estimated_work_days' => 2,
                'scope_summary' => 'Instalasi speaker 2 pintu + subwoofer (kabel bawaan pelanggan)',
            ])
            ->assertRedirect(route('admin.orders.show', $order));

        $quote2 = CustomOrderQuote::where('revision', 2)->firstOrFail();
        $this->assertSame('sent', $quote2->status);

        // Superseded/rejected quote 1 cannot be accepted
        $this->actingAs($buyer)
            ->post(route('orders.quotes.accept', [$order, $quote1]))
            ->assertRedirect(route('orders.show', $order));
        $this->assertEquals(0, $order->fresh()->total);

        // 4. Customer accepts revision 2
        $this->actingAs($buyer)
            ->post(route('orders.quotes.accept', [$order, $quote2]))
            ->assertRedirect(route('orders.show', $order));

        $order->refresh();
        $this->assertSame('accepted', $quote2->fresh()->status);
        $this->assertEquals(1250000, (float) $order->total);
        $this->assertSame('pending_payment', $order->status);
        $this->assertTrue($order->isPriceDetermined());

        $this->actingAs($buyer)->get(route('orders.show', $order))->assertSee('2 hari kerja')->assertDontSee('3 hari kerja');

        // 5. Payment page is now accessible and creates payment with accepted quote amount
        $this->actingAs($buyer)
            ->get(route('payment.show', $order))
            ->assertOk();

        $payment = Payment::where('order_id', $order->id)->firstOrFail();
        $this->assertEquals(1250000, (float) $payment->amount);
    }

    public function test_admin_cannot_approve_payment_for_unaccepted_custom_order(): void
    {
        $buyer = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);
        $admin->assignRole(Role::findOrCreate('admin'));

        $order = $this->createCustomOrder($buyer);
        $payment = Payment::create([
            'order_id' => $order->id,
            'payment_method' => 'cash',
            'payment_status' => 'pending',
            'amount' => 0,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.payments.approve', $payment))
            ->assertRedirect(route('admin.payments.show', $payment));

        $this->assertSame('pending', $payment->fresh()->payment_status);
    }
}
