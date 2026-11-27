<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Service;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = auth()->user()->getOrCreateCart();
        $cart->items()->whereNotNull('product_id')->delete();
        $cart->load(['items.service']);

        return view('cart.index', compact('cart'));
    }

    public function addProduct(Request $request)
    {
        return redirect()->route('services.index')
            ->with('error', 'Penjualan barang/produk tidak lagi tersedia. CarTune SCA hanya melayani pemesanan jasa.');
    }

    public function addService(Request $request)
    {
        $validated = $request->validate([
            'service_id' => ['required', 'exists:services,id'],
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $service = Service::findOrFail($validated['service_id']);

        if (!$service->is_active) {
            return back()->with('error', 'Layanan saat ini tidak aktif atau tidak tersedia.');
        }

        if ($service->price === null) {
            return back()->with('error', 'Layanan dengan harga kustom memerlukan konsultasi langsung dan belum dapat dipesan melalui keranjang online.');
        }

        $quantity = (int) ($validated['quantity'] ?? 1);
        $cart = auth()->user()->getOrCreateCart();

        $existing = $cart->items()->where('service_id', $service->id)->first();
        if ($existing) {
            $existing->update(['quantity' => $existing->quantity + $quantity]);
        } else {
            $cart->items()->create([
                'service_id' => $service->id,
                'quantity' => $quantity,
            ]);
        }

        return redirect()->route('cart.index')->with('success', "{$service->name} berhasil ditambahkan ke keranjang.");
    }

    public function update(Request $request, CartItem $cartItem)
    {
        abort_unless($cartItem->cart->user_id === auth()->id(), 403, 'Anda tidak berhak mengubah item keranjang ini.');

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $newQty = (int) $validated['quantity'];

        if (!$cartItem->isService() || !$cartItem->service || !$cartItem->service->is_active) {
            return back()->with('error', 'Layanan tidak tersedia.');
        }

        $cartItem->update(['quantity' => $newQty]);

        return back()->with('success', 'Jumlah layanan berhasil diperbarui.');
    }

    public function destroy(CartItem $cartItem)
    {
        abort_unless($cartItem->cart->user_id === auth()->id(), 403, 'Anda tidak berhak menghapus item keranjang ini.');

        $cartItem->delete();

        return back()->with('success', 'Layanan berhasil dihapus dari keranjang.');
    }
}
