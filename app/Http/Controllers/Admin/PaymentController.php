<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'all');
        $method = $request->get('method', 'all');

        $query = Payment::with(['order.user', 'verifier', 'bankAccount']);

        if ($status !== 'all' && in_array($status, ['pending', 'waiting_verification', 'paid', 'rejected'])) {
            $query->where('payment_status', $status);
        }

        if ($method !== 'all' && in_array($method, ['transfer', 'cash'])) {
            $query->where('payment_method', $method);
        }

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('order', function ($oq) use ($search) {
                    $oq->where('order_number', 'like', "%{$search}%")
                        ->orWhere('shipping_name', 'like', "%{$search}%")
                        ->orWhere('shipping_phone', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($uq) use ($search) {
                            $uq->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%")
                                ->orWhere('phone', 'like', "%{$search}%");
                        });
                })->orWhere('bank_name', 'like', "%{$search}%")
                    ->orWhere('account_number', 'like', "%{$search}%")
                    ->orWhere('account_name', 'like', "%{$search}%");
            });
        }

        $payments = $query->latest('updated_at')->paginate(15)->withQueryString();

        $counts = [
            'all' => Payment::count(),
            'waiting_verification' => Payment::where('payment_status', 'waiting_verification')->count(),
            'paid' => Payment::where('payment_status', 'paid')->count(),
            'rejected' => Payment::where('payment_status', 'rejected')->count(),
            'pending' => Payment::where('payment_status', 'pending')->count(),
            'transfer' => Payment::where('payment_method', 'transfer')->count(),
            'cash' => Payment::where('payment_method', 'cash')->count(),
        ];

        return view('admin.payments.index', compact('payments', 'counts', 'status', 'method'));
    }

    public function show(Payment $payment)
    {
        $payment->load(['order.user', 'order.items.product', 'order.items.service', 'verifier', 'bankAccount']);

        return view('admin.payments.show', compact('payment'));
    }

    public function approve(Payment $payment)
    {
        // Avoid corrupting state if already paid
        if ($payment->isPaid()) {
            return redirect()->route('admin.payments.show', $payment)
                ->with('info', 'Pembayaran ini sudah berstatus lunas sebelumnya.');
        }

        if (! $payment->order || ! $payment->order->canAcceptPayment()) {
            return redirect()->route('admin.payments.show', $payment)
                ->with('error', 'Pembayaran pesanan custom tidak dapat disetujui sebelum penawaran harga resmi disetujui pelanggan.');
        }

        // State Machine Guard: For Transfer, customer must have uploaded proof (waiting_verification)
        if ($payment->isTransfer() && (! $payment->isWaitingVerification() || empty($payment->proof_path))) {
            return redirect()->route('admin.payments.show', $payment)
                ->with('error', 'Persetujuan transfer bank hanya dapat diproses setelah pelanggan mengunggah bukti transfer.');
        }

        DB::transaction(function () use ($payment) {
            $payment->payment_status = 'paid';
            $payment->verified_at = now();
            $payment->verified_by = auth()->id();
            $payment->rejection_reason = null;

            if (! $payment->paid_at) {
                $payment->paid_at = now();
            }

            $payment->save();

            // Synchronize order status
            $payment->order()->update([
                'status' => 'paid',
            ]);
        });

        $methodLabel = $payment->isCash() ? 'Tunai (Cash)' : 'Transfer Bank';

        return redirect()->route('admin.payments.show', $payment)
            ->with('success', "Pembayaran {$methodLabel} untuk pesanan #{$payment->order->order_number} berhasil disetujui (Lunas).");
    }

    public function reject(Request $request, Payment $payment)
    {
        // Paid payment cannot be rejected directly without business intervention
        if ($payment->isPaid()) {
            return redirect()->route('admin.payments.show', $payment)
                ->with('error', 'Pembayaran yang sudah lunas tidak dapat ditolak.');
        }

        // State Machine Guard: Transfer payment rejection is only valid when waiting verification
        if ($payment->isTransfer() && ! $payment->isWaitingVerification()) {
            return redirect()->route('admin.payments.show', $payment)
                ->with('error', 'Penolakan hanya dapat dilakukan jika pembayaran transfer sedang dalam status menunggu verifikasi bukti transfer.');
        }

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:3', 'max:1000'],
        ], [
            'rejection_reason.required' => 'Alasan penolakan pembayaran wajib diisi.',
            'rejection_reason.min' => 'Alasan penolakan minimal 3 karakter.',
            'rejection_reason.max' => 'Alasan penolakan maksimal 1000 karakter.',
        ]);

        DB::transaction(function () use ($payment, $validated) {
            $payment->payment_status = 'rejected';
            $payment->rejection_reason = $validated['rejection_reason'];
            $payment->verified_at = now();
            $payment->verified_by = auth()->id();
            $payment->save();

            // Order stays in pending_payment so the customer can re-submit
            $payment->order()->update([
                'status' => 'pending_payment',
            ]);
        });

        return redirect()->route('admin.payments.show', $payment)
            ->with('warning', "Pembayaran untuk pesanan #{$payment->order->order_number} telah ditolak.");
    }
}
