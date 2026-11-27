<?php

namespace Tests\Feature;

use App\Models\BankAccount;
use App\Models\Category;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PaymentTest extends TestCase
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

    private function fakeImage(string $filename, string $format = 'png'): UploadedFile
    {
        $pngBase64 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==';
        return UploadedFile::fake()->createWithContent($filename, base64_decode($pngBase64));
    }

    private function createBankAccount(string $bankName = 'BCA', string $accNumber = '1234567890', bool $isActive = true): BankAccount
    {
        return BankAccount::create([
            'bank_name' => $bankName,
            'account_number' => $accNumber,
            'account_name' => 'SCA Audio Purwokerto',
            'is_active' => $isActive,
        ]);
    }

    private function setupOrderWithPayment(User $user, float $amount = 750000.0, string $method = 'transfer'): Order
    {
        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => 'CT-20261022-TEST1',
            'status' => 'pending_payment',
            'subtotal' => $amount,
            'shipping_cost' => 0,
            'total' => $amount,
            'requires_shipping' => false,
        ]);

        $payment = new Payment();
        $payment->order_id = $order->id;
        $payment->payment_method = $method;
        $payment->payment_status = 'pending';
        $payment->amount = $amount;
        $payment->save();

        return $order;
    }

    /* -------------------------------------------------------------------------
     | Checkout & Payment Creation Tests
     | ------------------------------------------------------------------------- */

    public function test_checkout_creates_pending_payment_with_transfer_method(): void
    {
        $user = $this->customer();
        $this->createBankAccount('BCA', '1234567890');

        $cat = Category::create(['name' => 'Speaker', 'slug' => 'speaker']);
        $product = Product::create([
            'category_id' => $cat->id,
            'name' => 'Tweeter SCA',
            'slug' => 'tweeter-sca',
            'price' => 500000,
            'stock' => 5,
            'is_active' => true,
        ]);

        $this->actingAs($user)->post('/cart/add-product', [
            'product_id' => $product->id,
            'quantity' => 1,
        ])->assertRedirect();

        $response = $this->actingAs($user)->post('/checkout', [
            'payment_method' => 'transfer',
            'shipping_name' => 'Budi Customer',
            'shipping_phone' => '08123456789',
            'shipping_address' => 'Jl. Audio No. 12',
            'shipping_city' => 'Purwokerto',
            'notes' => 'Tolong dicek sebelum kirim',
        ]);

        $order = Order::latest()->firstOrFail();
        $this->assertSame(1, Order::count());
        $this->assertSame('pending_payment', $order->status);

        $this->assertNotNull($order->payment);
        $this->assertSame('transfer', $order->payment->payment_method);
        $this->assertSame('pending', $order->payment->payment_status);
        $this->assertSame(500000.0, (float) $order->payment->amount);

        $response->assertRedirect(route('payment.show', $order));
    }

    public function test_checkout_creates_pending_payment_with_cash_method(): void
    {
        $user = $this->customer();

        $cat = Category::create(['name' => 'Ampli', 'slug' => 'ampli']);
        $product = Product::create([
            'category_id' => $cat->id,
            'name' => 'Power Monoblock',
            'slug' => 'power-monoblock',
            'price' => 1200000,
            'stock' => 3,
            'is_active' => true,
        ]);

        $this->actingAs($user)->post('/cart/add-product', [
            'product_id' => $product->id,
            'quantity' => 1,
        ])->assertRedirect();

        $response = $this->actingAs($user)->post('/checkout', [
            'payment_method' => 'cash',
            'shipping_name' => 'Budi Customer',
            'shipping_phone' => '08123456789',
            'shipping_address' => 'Jl. Audio No. 12',
            'shipping_city' => 'Purwokerto',
            'notes' => 'Bayar saat pasang di bengkel',
        ]);

        $order = Order::latest()->firstOrFail();
        $this->assertSame('cash', $order->payment->payment_method);
        $this->assertSame('pending', $order->payment->payment_status);
        $this->assertSame(1200000.0, (float) $order->payment->amount);

        $response->assertRedirect(route('payment.show', $order));
    }

    public function test_qris_is_rejected_as_payment_method_at_checkout(): void
    {
        $user = $this->customer();

        $cat = Category::create(['name' => 'Subwoofer', 'slug' => 'subwoofer']);
        $product = Product::create([
            'category_id' => $cat->id,
            'name' => 'Subwoofer 12 Inch',
            'slug' => 'subwoofer-12',
            'price' => 850000,
            'stock' => 2,
            'is_active' => true,
        ]);

        $this->actingAs($user)->post('/cart/add-product', [
            'product_id' => $product->id,
            'quantity' => 1,
        ])->assertRedirect();

        // Submitting 'qris' must fail server-side validation
        $response = $this->actingAs($user)->post('/checkout', [
            'payment_method' => 'qris',
        ]);

        $response->assertSessionHasErrors('payment_method');
        $this->assertSame(0, Order::count());
    }

    /* -------------------------------------------------------------------------
     | Customer Payment Page & Method Switching
     | ------------------------------------------------------------------------- */

    public function test_customer_can_view_payment_page_with_active_bank_accounts(): void
    {
        $user = $this->customer();
        $this->createBankAccount('BCA', '1234567890', true);
        $this->createBankAccount('BRI', '9876543210', true);
        $this->createBankAccount('MANDIRI', '5551234567', false); // Inactive

        $order = $this->setupOrderWithPayment($user, 350000, 'transfer');

        $response = $this->actingAs($user)->get(route('payment.show', $order));

        $response->assertOk();
        $response->assertSee($order->order_number);
        $response->assertSee('Transfer Bank');
        $response->assertSee('BCA');
        $response->assertSee('1234567890');
        $response->assertSee('BRI');
        $response->assertSee('9876543210');
        $response->assertDontSee('5551234567'); // Inactive account must not be shown
        $response->assertSee('Rp 350.000');
        $response->assertDontSee('QRIS (Semua Bank');
    }

    public function test_customer_cannot_view_or_upload_to_another_users_order(): void
    {
        $userA = $this->customer();
        $userB = $this->customer();
        $orderA = $this->setupOrderWithPayment($userA, 100000);
        $bank = $this->createBankAccount();

        // User B attempts to access User A's payment page
        $this->actingAs($userB)->get(route('payment.show', $orderA))->assertForbidden();

        // User B attempts to upload proof to User A's order
        $this->actingAs($userB)->post(route('payment.proof', $orderA), [
            'bank_account_id' => $bank->id,
            'proof' => $this->fakeImage('proof.png'),
        ])->assertForbidden();
    }

    public function test_customer_can_switch_payment_method_between_transfer_and_cash(): void
    {
        $user = $this->customer();
        $order = $this->setupOrderWithPayment($user, 400000, 'transfer');

        $this->assertSame('transfer', $order->payment->payment_method);

        // Switch to cash
        $this->actingAs($user)->patch(route('payment.method', $order), [
            'payment_method' => 'cash',
        ])->assertRedirect(route('payment.show', $order));

        $this->assertSame('cash', $order->fresh()->payment->payment_method);

        // Switch back to transfer
        $this->actingAs($user)->patch(route('payment.method', $order), [
            'payment_method' => 'transfer',
        ])->assertRedirect(route('payment.show', $order));

        $this->assertSame('transfer', $order->fresh()->payment->payment_method);
    }

    public function test_customer_cannot_switch_payment_method_while_waiting_verification(): void
    {
        Storage::fake('public');
        $user = $this->customer();
        $bank = $this->createBankAccount('BCA', '1234567890');
        $order = $this->setupOrderWithPayment($user, 400000, 'transfer');

        // Customer uploads proof -> status transitions to waiting_verification
        $this->actingAs($user)->post(route('payment.proof', $order), [
            'bank_account_id' => $bank->id,
            'proof' => $this->fakeImage('proof.png'),
        ]);

        $payment = $order->fresh()->payment;
        $this->assertSame('waiting_verification', $payment->payment_status);

        // Attempting to switch method to cash must be rejected
        $response = $this->actingAs($user)->patch(route('payment.method', $order), [
            'payment_method' => 'cash',
        ]);

        $response->assertRedirect(route('payment.show', $order));
        $response->assertSessionHas('error');

        // Payment method and status must remain untouched
        $paymentAfter = $order->fresh()->payment;
        $this->assertSame('transfer', $paymentAfter->payment_method);
        $this->assertSame('waiting_verification', $paymentAfter->payment_status);
        $this->assertNotNull($paymentAfter->proof_path);
    }

    public function test_payment_status_badge_accessor(): void
    {
        $payment = new Payment();

        $payment->payment_status = 'pending';
        $this->assertStringContainsString('amber', $payment->status_badge_class);

        $payment->payment_status = 'waiting_verification';
        $this->assertStringContainsString('sky', $payment->status_badge_class);

        $payment->payment_status = 'paid';
        $this->assertStringContainsString('emerald', $payment->status_badge_class);

        $payment->payment_status = 'rejected';
        $this->assertStringContainsString('rose', $payment->status_badge_class);

        $payment->payment_status = 'unknown';
        $this->assertStringContainsString('zinc', $payment->status_badge_class);
    }

    /* -------------------------------------------------------------------------
     | Transfer Proof Upload & Historical Snapshot Tests
     | ------------------------------------------------------------------------- */

    public function test_customer_can_upload_payment_proof_and_snapshot_is_stored(): void
    {
        Storage::fake('public');
        $user = $this->customer();
        $bank = $this->createBankAccount('BCA', '1234567890');
        $order = $this->setupOrderWithPayment($user, 450000, 'transfer');

        $response = $this->actingAs($user)->post(route('payment.proof', $order), [
            'bank_account_id' => $bank->id,
            'proof' => $this->fakeImage('transfer_receipt.jpg'),
        ]);

        $response->assertRedirect(route('payment.show', $order));
        $response->assertSessionHas('success');

        $payment = $order->fresh()->payment;
        $this->assertSame('waiting_verification', $payment->payment_status);
        $this->assertNotNull($payment->paid_at);
        $this->assertNotNull($payment->proof_path);

        // Assert bank snapshot is recorded
        $this->assertSame($bank->id, $payment->bank_account_id);
        $this->assertSame('BCA', $payment->bank_name);
        $this->assertSame('1234567890', $payment->account_number);
        $this->assertSame('SCA Audio Purwokerto', $payment->account_name);

        Storage::disk('public')->assertExists($payment->proof_path);
        $this->assertStringStartsWith('payments/', $payment->proof_path);
    }

    public function test_payment_snapshot_is_preserved_when_master_bank_account_is_modified(): void
    {
        Storage::fake('public');
        $user = $this->customer();
        $admin = $this->admin();
        $bank = $this->createBankAccount('BCA', '1234567890');
        $order = $this->setupOrderWithPayment($user, 500000, 'transfer');

        // Customer uploads proof to BCA 1234567890
        $this->actingAs($user)->post(route('payment.proof', $order), [
            'bank_account_id' => $bank->id,
            'proof' => $this->fakeImage('proof.png'),
        ]);

        $payment = $order->fresh()->payment;
        $this->assertSame('1234567890', $payment->account_number);

        // Later, Admin updates BCA account number to 9999999999
        $this->actingAs($admin)->put(route('admin.bank-accounts.update', $bank), [
            'bank_name' => 'BCA',
            'account_number' => '9999999999',
            'account_name' => 'SCA Audio Purwokerto Baru',
            'is_active' => '1',
        ])->assertRedirect();

        // Crucial requirement: Historical payment record retains the original snapshot!
        $payment->refresh();
        $this->assertSame('1234567890', $payment->account_number);
        $this->assertSame('SCA Audio Purwokerto', $payment->account_name);
    }

    public function test_admin_soft_deleting_bank_account_preserves_past_payment_reference(): void
    {
        Storage::fake('public');
        $user = $this->customer();
        $admin = $this->admin();
        $bank = $this->createBankAccount('BRI', '777888999');
        $order = $this->setupOrderWithPayment($user, 250000, 'transfer');

        $this->actingAs($user)->post(route('payment.proof', $order), [
            'bank_account_id' => $bank->id,
            'proof' => $this->fakeImage('proof.png'),
        ]);

        // Admin deletes bank account
        $this->actingAs($admin)->delete(route('admin.bank-accounts.destroy', $bank))
            ->assertRedirect(route('admin.bank-accounts.index'));

        // Soft deleted: bank account is not permanently gone
        $this->assertSoftDeleted('bank_accounts', ['id' => $bank->id]);

        // Past payment still resolves relationship and snapshot
        $payment = $order->fresh()->payment;
        $this->assertNotNull($payment->bankAccount);
        $this->assertSame('BRI', $payment->bank_name);
        $this->assertSame('777888999', $payment->account_number);
    }

    /* -------------------------------------------------------------------------
     | Cash Payment Specific Tests
     | ------------------------------------------------------------------------- */

    public function test_cash_payment_does_not_accept_proof_upload_and_admin_can_approve(): void
    {
        $user = $this->customer();
        $admin = $this->admin();
        $order = $this->setupOrderWithPayment($user, 300000, 'cash');

        // Attempting to upload proof for cash is rejected
        $this->actingAs($user)->post(route('payment.proof', $order), [
            'proof' => $this->fakeImage('proof.png'),
        ])->assertSessionHas('error');

        // Customer views cash instruction
        $this->actingAs($user)->get(route('payment.show', $order))
            ->assertOk()
            ->assertSee('Pembayaran Tunai (Cash di Bengkel)')
            ->assertDontSee('Unggah Bukti Transfer Bank');

        // Admin approves cash payment directly when customer pays at workshop
        $payment = $order->payment;
        $this->actingAs($admin)->post(route('admin.payments.approve', $payment))
            ->assertRedirect(route('admin.payments.show', $payment))
            ->assertSessionHas('success');

        $payment->refresh();
        $order->refresh();

        $this->assertSame('paid', $payment->payment_status);
        $this->assertSame('paid', $order->status);
        $this->assertSame($admin->id, $payment->verified_by);
        $this->assertNotNull($payment->verified_at);
        $this->assertNotNull($payment->paid_at);
    }

    /* -------------------------------------------------------------------------
     | Admin Verification & Rejection Tests
     | ------------------------------------------------------------------------- */

    public function test_admin_cannot_approve_pending_transfer_without_proof(): void
    {
        $user = $this->customer();
        $admin = $this->admin();
        $order = $this->setupOrderWithPayment($user, 200000, 'transfer');
        $payment = $order->payment;

        // Pending transfer without proof must not be approved
        $this->actingAs($admin)->post(route('admin.payments.approve', $payment))
            ->assertRedirect(route('admin.payments.show', $payment))
            ->assertSessionHas('error');

        $this->assertSame('pending', $payment->fresh()->payment_status);
    }

    public function test_admin_can_approve_transfer_after_proof_is_uploaded(): void
    {
        Storage::fake('public');
        $user = $this->customer();
        $admin = $this->admin();
        $bank = $this->createBankAccount();
        $order = $this->setupOrderWithPayment($user, 600000, 'transfer');

        $this->actingAs($user)->post(route('payment.proof', $order), [
            'bank_account_id' => $bank->id,
            'proof' => $this->fakeImage('proof.png'),
        ]);

        $payment = $order->fresh()->payment;

        // Admin approves
        $this->actingAs($admin)->post(route('admin.payments.approve', $payment))
            ->assertRedirect(route('admin.payments.show', $payment))
            ->assertSessionHas('success');

        $payment->refresh();
        $order->refresh();

        $this->assertSame('paid', $payment->payment_status);
        $this->assertSame('paid', $order->status);
        $this->assertSame($admin->id, $payment->verified_by);
    }

    public function test_admin_can_reject_transfer_with_required_reason_and_customer_can_retry(): void
    {
        Storage::fake('public');
        $user = $this->customer();
        $admin = $this->admin();
        $bank = $this->createBankAccount();
        $order = $this->setupOrderWithPayment($user, 900000, 'transfer');

        $this->actingAs($user)->post(route('payment.proof', $order), [
            'bank_account_id' => $bank->id,
            'proof' => $this->fakeImage('proof.png'),
        ]);

        $payment = $order->fresh()->payment;

        // Reject without reason fails validation
        $this->actingAs($admin)->post(route('admin.payments.reject', $payment), [
            'rejection_reason' => '',
        ])->assertSessionHasErrors('rejection_reason');

        // Valid rejection
        $this->actingAs($admin)->post(route('admin.payments.reject', $payment), [
            'rejection_reason' => 'Nominal transfer kurang Rp 50.000',
        ])->assertRedirect(route('admin.payments.show', $payment));

        $payment->refresh();
        $this->assertSame('rejected', $payment->payment_status);
        $this->assertSame('pending_payment', $order->fresh()->status);

        // Customer sees rejection reason
        $this->actingAs($user)->get(route('payment.show', $order))
            ->assertOk()
            ->assertSee('Bukti Transfer Ditolak')
            ->assertSee('Nominal transfer kurang Rp 50.000');

        // Customer retries uploading correct proof
        $this->actingAs($user)->post(route('payment.proof', $order), [
            'bank_account_id' => $bank->id,
            'proof' => $this->fakeImage('correct.png'),
        ])->assertRedirect(route('payment.show', $order));

        $this->assertSame('waiting_verification', $payment->fresh()->payment_status);
    }

    /* -------------------------------------------------------------------------
     | Admin Bank Account Master Data CRUD & Authorization Tests
     | ------------------------------------------------------------------------- */

    public function test_admin_can_crud_and_toggle_bank_accounts(): void
    {
        $admin = $this->admin();

        // 1. Index
        $this->actingAs($admin)->get(route('admin.bank-accounts.index'))
            ->assertOk()
            ->assertSee('Manajemen Rekening Bank');

        // 2. Create
        $this->actingAs($admin)->get(route('admin.bank-accounts.create'))->assertOk();

        $this->actingAs($admin)->post(route('admin.bank-accounts.store'), [
            'bank_name' => 'BCA',
            'account_name' => 'SCA Audio Purwokerto',
            'account_number' => '1234567890',
            'is_active' => '1',
        ])->assertRedirect(route('admin.bank-accounts.index'));

        $bca = BankAccount::where('account_number', '1234567890')->firstOrFail();
        $this->assertTrue($bca->is_active);

        // 3. Create second active bank account (multiple active bank accounts supported!)
        $this->actingAs($admin)->post(route('admin.bank-accounts.store'), [
            'bank_name' => 'BRI',
            'account_name' => 'SCA Audio Purwokerto',
            'account_number' => '9876543210',
            'is_active' => '1',
        ]);

        $bri = BankAccount::where('account_number', '9876543210')->firstOrFail();
        $this->assertTrue($bca->fresh()->is_active);
        $this->assertTrue($bri->fresh()->is_active);

        // 4. Toggle active state
        $this->actingAs($admin)->patch(route('admin.bank-accounts.toggle', $bca))
            ->assertRedirect(route('admin.bank-accounts.index'));
        $this->assertFalse($bca->fresh()->is_active);

        // 5. Update
        $this->actingAs($admin)->put(route('admin.bank-accounts.update', $bca), [
            'bank_name' => 'BCA',
            'account_name' => 'SCA Audio Purwokerto',
            'account_number' => '1234567890',
            'is_active' => '1',
        ])->assertRedirect(route('admin.bank-accounts.index'));
        $this->assertTrue($bca->fresh()->is_active);

        // 6. Delete
        $this->actingAs($admin)->delete(route('admin.bank-accounts.destroy', $bca))
            ->assertRedirect(route('admin.bank-accounts.index'));
        $this->assertSoftDeleted('bank_accounts', ['id' => $bca->id]);
    }

    public function test_customer_cannot_access_or_manipulate_admin_bank_accounts(): void
    {
        $user = $this->customer();
        $bank = $this->createBankAccount();

        $this->actingAs($user)->get('/admin/bank-accounts')->assertForbidden();
        $this->actingAs($user)->get('/admin/bank-accounts/create')->assertForbidden();
        $this->actingAs($user)->post('/admin/bank-accounts', ['bank_name' => 'HACK'])->assertForbidden();
        $this->actingAs($user)->get("/admin/bank-accounts/{$bank->id}/edit")->assertForbidden();
        $this->actingAs($user)->put("/admin/bank-accounts/{$bank->id}", ['bank_name' => 'HACK'])->assertForbidden();
        $this->actingAs($user)->patch("/admin/bank-accounts/{$bank->id}/toggle")->assertForbidden();
        $this->actingAs($user)->delete("/admin/bank-accounts/{$bank->id}")->assertForbidden();
    }

    /* -------------------------------------------------------------------------
     | Security & Validation Tests
     | ------------------------------------------------------------------------- */

    public function test_invalid_proof_file_extension_and_mime_are_rejected(): void
    {
        Storage::fake('public');
        $user = $this->customer();
        $bank = $this->createBankAccount();
        $order = $this->setupOrderWithPayment($user, 200000, 'transfer');

        $evilFile = UploadedFile::fake()->create('shell.php', 20, 'application/x-php');
        $this->actingAs($user)->post(route('payment.proof', $order), [
            'bank_account_id' => $bank->id,
            'proof' => $evilFile,
        ])->assertSessionHasErrors('proof');

        $this->assertSame('pending', $order->fresh()->payment->payment_status);
    }

    public function test_customer_cannot_mass_assign_payment_status_or_amount(): void
    {
        Storage::fake('public');
        $user = $this->customer();
        $bank = $this->createBankAccount();
        $order = $this->setupOrderWithPayment($user, 750000, 'transfer');

        $this->actingAs($user)->post(route('payment.proof', $order), [
            'bank_account_id' => $bank->id,
            'proof' => $this->fakeImage('proof.png'),
            'payment_status' => 'paid',
            'amount' => 100, // Attempt price tampering
        ]);

        $payment = $order->fresh()->payment;
        $this->assertSame('waiting_verification', $payment->payment_status);
        $this->assertSame(750000.0, (float) $payment->amount);
    }

    public function test_database_seeder_does_not_seed_bank_accounts(): void
    {
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
        $this->assertSame(0, BankAccount::count(), 'DatabaseSeeder must not seed any default or hardcoded bank accounts.');
    }

    public function test_payment_page_shows_unavailable_notice_when_no_active_bank_accounts(): void
    {
        $user = $this->customer();
        $order = $this->setupOrderWithPayment($user, 350000, 'transfer');

        // Ensure zero bank accounts in DB
        BankAccount::query()->forceDelete();

        $response = $this->actingAs($user)->get(route('payment.show', $order));

        $response->assertOk();
        $response->assertSee('Rekening bank belum tersedia');
        $response->assertDontSee('Pilih Rekening Bank Tujuan Transfer');
    }

    public function test_customer_cannot_upload_proof_when_no_active_bank_accounts(): void
    {
        Storage::fake('public');
        $user = $this->customer();
        $order = $this->setupOrderWithPayment($user, 350000, 'transfer');

        BankAccount::query()->forceDelete();

        $response = $this->actingAs($user)->post(route('payment.proof', $order), [
            'bank_account_id' => 999,
            'proof' => $this->fakeImage('proof.png'),
        ]);

        $response->assertRedirect(route('payment.show', $order));
        $response->assertSessionHas('error');
        $this->assertSame('pending', $order->fresh()->payment->payment_status);
    }

    public function test_customer_cannot_choose_inactive_bank_account_for_transfer(): void
    {
        Storage::fake('public');
        $user = $this->customer();
        $inactiveBank = $this->createBankAccount('BCA', '111222333', false);
        $activeBank = $this->createBankAccount('BRI', '444555666', true);
        $order = $this->setupOrderWithPayment($user, 350000, 'transfer');

        // Attempt to submit inactive bank account ID
        $response = $this->actingAs($user)->post(route('payment.proof', $order), [
            'bank_account_id' => $inactiveBank->id,
            'proof' => $this->fakeImage('proof.png'),
        ]);

        $response->assertSessionHasErrors('bank_account_id');
        $this->assertSame('pending', $order->fresh()->payment->payment_status);
    }
}

