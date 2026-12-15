<?php

namespace App\Http\Controllers;

use App\Models\ProductCartItem;
use App\Models\Workshop;
use App\Services\InventoryOrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class InventoryCheckoutController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $items = $request->user()->productCartItems()->with(['product.workshop', 'product.images'])->get();
        if ($items->isEmpty()) {
            return redirect()->route('inventory.cart.index')->with('error', 'Keranjang barang Anda masih kosong.');
        }

        $workshopIds = $items->pluck('product.workshop_id')->filter()->unique();
        $workshops = Workshop::active()->whereIn('id', $workshopIds)->orderBy('name')->get();
        if ($workshops->isEmpty()) {
            return redirect()->route('inventory.cart.index')->with('error', 'Bengkel pengambilan untuk barang di keranjang Anda sedang tidak tersedia.');
        }

        $selectedWorkshopId = (int) old('workshop_id', $request->integer('workshop'));
        $selectedWorkshop = $workshops->firstWhere('id', $selectedWorkshopId) ?? $workshops->first();
        $selectedItems = $items->filter(fn (ProductCartItem $item) => $item->product?->workshop_id === $selectedWorkshop->id);

        return view('inventory.checkout', [
            'user' => $request->user(),
            'workshops' => $workshops,
            'selectedWorkshop' => $selectedWorkshop,
            'selectedItems' => $selectedItems,
            'total' => $selectedItems->sum->subtotal,
            'otherItemsCount' => $items->count() - $selectedItems->count(),
        ]);
    }

    public function store(Request $request, InventoryOrderService $orders): RedirectResponse
    {
        $validated = $request->validate([
            'workshop_id' => ['required', 'integer'],
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9\s\-]{8,20}$/'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'workshop_id.required' => 'Pilih bengkel tempat pengambilan barang.',
            'customer_name.required' => 'Nama pemesan wajib diisi.',
            'customer_phone.required' => 'Nomor WhatsApp / telepon wajib diisi untuk konfirmasi pengambilan.',
            'customer_phone.regex' => 'Nomor WhatsApp / telepon tidak valid.',
        ]);

        try {
            $order = $orders->placeOrder($request->user(), (int) $validated['workshop_id'], [
                'customer_name' => trim($validated['customer_name']),
                'customer_phone' => trim($validated['customer_phone']),
                'notes' => $validated['notes'] ?? null,
            ]);
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            report($exception);

            return back()->withInput()->with('error', 'Pesanan gagal diproses karena gangguan sistem. Stok dan keranjang Anda tidak berubah. Silakan coba lagi.');
        }

        $order->load('workshop');

        return redirect()->route('orders.show', $order)->with('success', "Pesanan #{$order->order_number} berhasil dibuat dan menunggu konfirmasi admin. Barang diambil di {$order->workshop->name}; pembayaran dilakukan saat pengambilan.");
    }
}
