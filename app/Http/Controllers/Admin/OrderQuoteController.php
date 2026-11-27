<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomOrderQuote;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderQuoteController extends Controller
{
    public function store(Request $request, Order $order): RedirectResponse
    {
        if (! $order->isCustom()) {
            return back()->with('error', 'Penawaran custom hanya berlaku untuk pesanan bertipe Custom.');
        }

        if (in_array($order->status, ['completed', 'cancelled'], true)) {
            return back()->with('error', 'Penawaran tidak dapat dikirim untuk pesanan yang sudah selesai atau dibatalkan.');
        }

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1000', 'max:500000000'],
            'scope_summary' => ['required', 'string', 'min:5', 'max:2000'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'amount.required' => 'Nominal penawaran wajib diisi.',
            'amount.numeric' => 'Nominal penawaran harus berupa angka.',
            'amount.min' => 'Nominal penawaran minimal Rp 1.000.',
            'scope_summary.required' => 'Ringkasan lingkup pekerjaan wajib diisi.',
            'scope_summary.min' => 'Ringkasan lingkup pekerjaan minimal 5 karakter.',
        ]);

        $blocked = DB::transaction(function () use ($order, $validated): bool {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);

            if ($lockedOrder->acceptedQuote()->exists() || ($lockedOrder->payment && $lockedOrder->payment->isPaid())) {
                return true;
            }

            $lockedOrder->quotes()
                ->where('status', 'sent')
                ->update(['status' => 'superseded']);

            $nextRevision = ((int) $lockedOrder->quotes()->max('revision')) + 1;

            CustomOrderQuote::create([
                'order_id' => $lockedOrder->id,
                'revision' => $nextRevision,
                'amount' => $validated['amount'],
                'scope_summary' => trim($validated['scope_summary']),
                'admin_notes' => isset($validated['admin_notes']) ? trim($validated['admin_notes']) : null,
                'status' => 'sent',
                'created_by' => auth()->id(),
                'sent_at' => now(),
            ]);

            return false;
        });

        if ($blocked) {
            return back()->with('error', 'Penawaran sudah disetujui pelanggan atau pembayaran sudah lunas.');
        }

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Penawaran harga resmi berhasil dikirim ke pelanggan.');
    }
}
