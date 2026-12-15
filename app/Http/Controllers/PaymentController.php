<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    public function show(Order $order)
    {
        // Enforce ownership: customer can only view payment of their own order (or admin)
        abort_unless(
            $order->user_id === auth()->id() || auth()->user()->isAdmin(),
            403,
            'Anda tidak berwenang melihat halaman pembayaran ini.'
        );

        if (! $order->canAcceptPayment()) {
            return $this->paymentUnavailable($order);
        }

        $payment = $order->payment;

        // Ensure a payment record exists for this order
        if (! $payment) {
            $payment = new Payment;
            $payment->order_id = $order->id;
            $payment->payment_method = 'transfer';
            $payment->payment_status = 'pending';
            $payment->amount = $order->total;
            $payment->save();
            $order->setRelation('payment', $payment);
        }

        // Active bank accounts for customer transfer
        $activeBankAccounts = BankAccount::active()->orderBy('bank_name')->get();

        $order->load(['items.product', 'items.service']);
        $payment->load('bankAccount');

        return view('payment.show', compact('order', 'payment', 'activeBankAccounts'));
    }

    public function switchMethod(Request $request, Order $order)
    {
        // Strictly only the order owner can change payment method
        abort_unless(
            $order->user_id === auth()->id(),
            403,
            'Anda tidak berwenang mengubah metode pembayaran untuk pesanan ini.'
        );

        if (! $order->canAcceptPayment()) {
            return $this->paymentUnavailable($order);
        }

        $payment = $order->payment;
        if (! $payment) {
            $payment = new Payment;
            $payment->order_id = $order->id;
            $payment->payment_method = 'transfer';
            $payment->payment_status = 'pending';
            $payment->amount = $order->total;
            $payment->save();
        }

        if ($payment->isPaid()) {
            return redirect()->route('payment.show', $order)
                ->with('error', 'Pesanan ini sudah berstatus lunas. Metode pembayaran tidak dapat diubah.');
        }

        // Prevent switching if payment proof is currently awaiting admin verification
        if ($payment->isWaitingVerification()) {
            return redirect()->route('payment.show', $order)
                ->with('error', 'Metode pembayaran tidak dapat diubah karena bukti transfer telah diunggah dan sedang dalam proses verifikasi oleh admin.');
        }

        $validated = $request->validate([
            'payment_method' => ['required', 'string', 'in:transfer,cash'],
        ], [
            'payment_method.required' => 'Pilih metode pembayaran.',
            'payment_method.in' => 'Pilihan metode pembayaran hanya Transfer Bank atau Cash.',
        ]);

        if ($payment->payment_method === $validated['payment_method']) {
            return redirect()->route('payment.show', $order);
        }

        if ($validated['payment_method'] === 'cash') {
            // Remove old proof file if exists
            if ($payment->proof_path && Storage::disk('public')->exists($payment->proof_path)) {
                Storage::disk('public')->delete($payment->proof_path);
            }

            // Clean irrelevant transfer snapshot details and reset to clean cash state
            $payment->payment_method = 'cash';
            $payment->payment_status = 'pending';
            $payment->proof_path = null;
            $payment->bank_account_id = null;
            $payment->bank_name = null;
            $payment->account_name = null;
            $payment->account_number = null;
            $payment->paid_at = null;
            $payment->rejection_reason = null;
        } else {
            // Switching to transfer
            $payment->payment_method = 'transfer';
            $payment->payment_status = 'pending';
        }

        $payment->save();

        $label = $validated['payment_method'] === 'cash' ? 'Tunai (Cash di Bengkel)' : 'Transfer Bank';

        return redirect()->route('payment.show', $order)
            ->with('success', "Metode pembayaran berhasil diubah ke {$label}.");
    }

    public function uploadProof(Request $request, Order $order)
    {
        // Strictly only the order owner can upload payment proof
        abort_unless(
            $order->user_id === auth()->id(),
            403,
            'Anda tidak berwenang mengunggah bukti pembayaran untuk pesanan ini.'
        );

        if (! $order->canAcceptPayment()) {
            return $this->paymentUnavailable($order);
        }

        $payment = $order->payment;
        if (! $payment) {
            $payment = new Payment;
            $payment->order_id = $order->id;
            $payment->payment_method = 'transfer';
            $payment->payment_status = 'pending';
            $payment->amount = $order->total;
            $payment->save();
        }

        // Prevent tampering if payment is already approved and paid
        if ($payment->isPaid()) {
            return redirect()->route('payment.show', $order)
                ->with('error', 'Pesanan ini sudah berstatus lunas. Bukti pembayaran tidak dapat diubah lagi.');
        }

        // Cash payments do not require or allow transfer proof uploads
        if ($payment->isCash()) {
            return redirect()->route('payment.show', $order)
                ->with('error', 'Metode pembayaran Tunai (Cash) tidak memerlukan unggah bukti transfer. Silakan bayar langsung di bengkel.');
        }

        // Customer cannot proceed with transfer if there are no active bank accounts in database
        if (BankAccount::active()->count() === 0) {
            return redirect()->route('payment.show', $order)
                ->with('error', 'Saat ini belum ada rekening bank aktif yang dapat menerima transfer. Silakan hubungi admin bengkel atau gunakan metode pembayaran Cash.');
        }

        $maxSize = config('payment.proof_max_size_kb', 2048);

        $request->validate([
            'bank_account_id' => [
                'required',
                Rule::exists('bank_accounts', 'id')
                    ->where('is_active', true)
                    ->whereNull('deleted_at'),
            ],
            'proof' => [
                'required',
                'file',
                'image',
                'mimes:jpeg,jpg,png,webp',
                'max:'.$maxSize,
            ],
        ], [
            'bank_account_id.required' => 'Pilih salah satu rekening bank tujuan transfer Anda.',
            'bank_account_id.exists' => 'Rekening bank yang dipilih tidak valid, sedang tidak aktif, atau sudah tidak tersedia.',
            'proof.required' => 'Wajib memilih file gambar bukti transfer pembayaran.',
            'proof.file' => 'Bukti pembayaran harus berupa berkas yang valid.',
            'proof.image' => 'File bukti pembayaran harus berupa gambar.',
            'proof.mimes' => 'Format file yang diterima hanya: JPG, JPEG, PNG, atau WEBP.',
            'proof.max' => "Ukuran file bukti pembayaran maksimal {$maxSize} KB (2MB).",
        ]);

        $bankAccount = BankAccount::active()->findOrFail($request->bank_account_id);

        // Remove old proof file if customer is re-uploading
        if ($payment->proof_path && Storage::disk('public')->exists($payment->proof_path)) {
            Storage::disk('public')->delete($payment->proof_path);
        }

        // Store with randomized hash filename
        $path = $request->file('proof')->store('payments', 'public');

        // Snapshot bank account details for transaction consistency
        $payment->bank_account_id = $bankAccount->id;
        $payment->bank_name = $bankAccount->bank_name;
        $payment->account_name = $bankAccount->account_name;
        $payment->account_number = $bankAccount->account_number;
        $payment->payment_method = 'transfer';
        $payment->proof_path = $path;
        $payment->payment_status = 'waiting_verification';
        $payment->paid_at = now();
        $payment->rejection_reason = null;
        $payment->save();

        return redirect()->route('payment.show', $order)
            ->with('success', 'Bukti transfer berhasil diunggah dan sedang menunggu verifikasi oleh admin.');
    }

    private function paymentUnavailable(Order $order): RedirectResponse
    {
        $message = $order->isProductOrder()
            ? 'Pesanan barang tidak dibayar online. Pembayaran dilakukan langsung saat pengambilan di bengkel.'
            : 'Pembayaran untuk pesanan custom hanya dapat dilakukan setelah Anda menyetujui penawaran harga resmi dari admin.';

        return redirect()->route('orders.show', $order)->with('error', $message);
    }
}
