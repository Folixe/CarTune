<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCartItem;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InventoryCartController extends Controller
{
    public function index(Request $request): View
    {
        $items = $this->cartItems($request);

        return view('inventory.cart', [
            'itemsByWorkshop' => $items->groupBy(fn (ProductCartItem $item) => $item->product?->workshop?->name ?? 'Bengkel belum ditentukan'),
            'total' => $items->filter->isOrderable()->sum->subtotal,
            'hasUnavailableItems' => $items->contains(fn (ProductCartItem $item) => ! $item->isOrderable()),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:999'],
        ]);

        $product = Product::with('workshop')->findOrFail($validated['product_id']);
        if (! $product->isOrderable()) {
            return back()->with('error', 'Barang ini sedang tidak tersedia untuk dipesan.');
        }

        $cartItem = $request->user()->productCartItems()->firstOrNew(['product_id' => $product->id]);
        $quantity = ($cartItem->exists ? $cartItem->quantity : 0) + (int) ($validated['quantity'] ?? 1);
        if ($quantity > $product->stock) {
            return back()->with('error', $product->stock > 0
                ? "Jumlah melebihi stok \"{$product->name}\". Stok tersedia: {$product->stock}."
                : "Stok \"{$product->name}\" sedang habis.");
        }

        $cartItem->quantity = $quantity;
        $cartItem->save();

        return redirect()->route('inventory.cart.index')->with('success', "{$product->name} berhasil ditambahkan ke keranjang barang.");
    }

    public function update(Request $request, int $cartItem): RedirectResponse
    {
        $item = $request->user()->productCartItems()->with('product.workshop')->findOrFail($cartItem);
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:999'],
        ]);

        if (! $item->product?->isOrderable()) {
            return back()->with('error', 'Barang ini sudah tidak tersedia. Silakan hapus dari keranjang.');
        }

        if ($validated['quantity'] > $item->product->stock) {
            return back()->with('error', "Jumlah melebihi stok \"{$item->product->name}\". Stok tersedia: {$item->product->stock}.");
        }

        $item->update(['quantity' => $validated['quantity']]);

        return back()->with('success', 'Jumlah barang berhasil diperbarui.');
    }

    public function destroy(Request $request, int $cartItem): RedirectResponse
    {
        $request->user()->productCartItems()->findOrFail($cartItem)->delete();

        return back()->with('success', 'Barang berhasil dihapus dari keranjang.');
    }

    /**
     * @return Collection<int, ProductCartItem>
     */
    private function cartItems(Request $request): Collection
    {
        return $request->user()->productCartItems()->with(['product.workshop', 'product.images'])->latest()->get();
    }
}
