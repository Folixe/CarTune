<?php

namespace App\Http\Controllers;

use App\Models\CustomOrderQuote;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderQuoteController extends Controller
{
    public function accept(Order $order, CustomOrderQuote $quote): RedirectResponse
    {
        abort_unless($order->user_id === auth()->id(), 403);
        abort_unless($quote->order_id === $order->id, 404);

        $error = DB::transaction(function () use ($order, $quote): ?string {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);
            $lockedQuote = CustomOrderQuote::query()->lockForUpdate()->findOrFail($quote->id);

            if (! $lockedOrder->isCustom() || in_array($lockedOrder->status, ['completed', 'cancelled'], true)) {
                return 'Pesanan ini tidak dapat menyetujui penawaran.';
            }

            if ($lockedOrder->acceptedQuote()->exists()) {
                return 'Penawaran untuk pesanan ini sudah disetujui sebelumnya.';
            }

            if (! $lockedQuote->isSent()) {
                return 'Penawaran ini sudah tidak aktif. Silakan gunakan penawaran terbaru.';
            }

            $lockedQuote->update([
                'status' => 'accepted',
                'responded_at' => now(),
            ]);

            $lockedOrder->update([
                'subtotal' => $lockedQuote->amount,
                'total' => $lockedQuote->amount,
                'status' => $lockedOrder->status === 'pending' ? 'pending_payment' : $lockedOrder->status,
            ]);

            if ($lockedOrder->payment && ! $lockedOrder->payment->isPaid()) {
                $lockedOrder->payment->update(['amount' => $lockedQuote->amount]);
            }

            return null;
        });

        if ($error !== null) {
            return redirect()->route('orders.show', $order)->with('error', $error);
        }

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Penawaran harga disetujui. Silakan lanjutkan ke pembayaran.');
    }

    public function reject(Request $request, Order $order, CustomOrderQuote $quote): RedirectResponse
    {
        abort_unless($order->user_id === auth()->id(), 403);
        abort_unless($quote->order_id === $order->id, 404);

        $validated = $request->validate([
            'customer_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $error = DB::transaction(function () use ($order, $quote, $validated): ?string {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);
            $lockedQuote = CustomOrderQuote::query()->lockForUpdate()->findOrFail($quote->id);

            if ($lockedOrder->acceptedQuote()->exists()) {
                return 'Penawaran yang sudah disetujui tidak dapat ditolak.';
            }

            if (! $lockedQuote->isSent()) {
                return 'Penawaran ini sudah tidak aktif.';
            }

            $lockedQuote->update([
                'status' => 'rejected',
                'customer_notes' => isset($validated['customer_notes']) ? trim($validated['customer_notes']) : null,
                'responded_at' => now(),
            ]);

            return null;
        });

        if ($error !== null) {
            return redirect()->route('orders.show', $order)->with('error', $error);
        }

        return redirect()
            ->route('orders.show', $order)
            ->with('info', 'Penawaran ditolak. Admin akan meninjau catatan Anda dan mengirimkan revisi penawaran.');
    }
}
