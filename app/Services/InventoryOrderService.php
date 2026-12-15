<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductCartItem;
use App\Models\User;
use App\Models\Workshop;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Places inventory (barang) pickup orders and moves them through their status lifecycle.
 *
 * Stock flow: stock is reserved (decremented) when the order is placed, so a "Menunggu Konfirmasi"
 * order already holds its items. Stock is released (incremented) only when the order is cancelled.
 * A completed order keeps the stock deducted.
 */
class InventoryOrderService
{
    /**
     * Turn the user's cart items for one workshop into a pending pickup order.
     *
     * @param  array{customer_name: string, customer_phone: string, notes?: string|null}  $contact
     *
     * @throws ValidationException when the workshop, an item, or its stock is no longer available.
     */
    public function placeOrder(User $user, int $workshopId, array $contact): Order
    {
        return DB::transaction(function () use ($user, $workshopId, $contact): Order {
            $workshop = Workshop::whereKey($workshopId)->lockForUpdate()->first();
            if (! $workshop || ! $workshop->is_active) {
                throw ValidationException::withMessages([
                    'workshop_id' => 'Bengkel pengambilan yang dipilih sedang tidak tersedia. Silakan pilih bengkel lain.',
                ]);
            }

            /** @var Collection<int, ProductCartItem> $cartItems */
            $cartItems = $user->productCartItems()
                ->whereHas('product', fn ($query) => $query->where('workshop_id', $workshop->id))
                ->lockForUpdate()
                ->get();

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'workshop_id' => 'Keranjang Anda tidak memiliki barang yang dapat diambil di bengkel ini.',
                ]);
            }

            $products = Product::whereIn('id', $cartItems->pluck('product_id'))->lockForUpdate()->get()->keyBy('id');
            $problems = [];
            foreach ($cartItems as $cartItem) {
                $product = $products->get($cartItem->product_id);
                if (! $product || ! $product->is_active || $product->workshop_id !== $workshop->id) {
                    $problems[] = 'Barang "'.($product?->name ?? 'tidak dikenal').'" sudah tidak tersedia.';
                } elseif ($cartItem->quantity > $product->stock) {
                    $problems[] = "Stok \"{$product->name}\" tidak mencukupi. Tersisa {$product->stock}, Anda memesan {$cartItem->quantity}.";
                }
            }

            if ($problems !== []) {
                throw ValidationException::withMessages(['cart' => $problems]);
            }

            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => $this->generateOrderNumber(),
                'order_type' => 'product',
                'workshop_id' => $workshop->id,
                'status' => 'pending',
                'status_changed_at' => now(),
                'subtotal' => 0,
                'shipping_cost' => 0,
                'total' => 0,
                'requires_shipping' => false,
                'shipping_name' => $contact['customer_name'],
                'shipping_phone' => $contact['customer_phone'],
                'notes' => $contact['notes'] ?? null,
            ]);

            $total = 0;
            foreach ($cartItems as $cartItem) {
                $product = $products->get($cartItem->product_id);
                $reserved = Product::whereKey($product->id)
                    ->where('stock', '>=', $cartItem->quantity)
                    ->decrement('stock', $cartItem->quantity);

                if ($reserved === 0) {
                    throw ValidationException::withMessages([
                        'cart' => "Stok \"{$product->name}\" baru saja berubah dan tidak lagi mencukupi. Silakan periksa keranjang Anda.",
                    ]);
                }

                $lineSubtotal = (float) $product->price * $cartItem->quantity;
                $total += $lineSubtotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'service_id' => null,
                    'item_type' => 'product',
                    'item_name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $cartItem->quantity,
                    'subtotal' => $lineSubtotal,
                ]);
            }

            $order->update(['subtotal' => $total, 'total' => $total]);
            ProductCartItem::whereKey($cartItems->modelKeys())->delete();

            return $order;
        });
    }

    /**
     * Move an inventory order to its next status, releasing reserved stock when it is cancelled.
     *
     * @throws ValidationException when the transition is not allowed from the current status.
     */
    public function changeStatus(Order $order, string $status): Order
    {
        return DB::transaction(function () use ($order, $status): Order {
            $order = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            if (! in_array($status, $order->nextProductStatuses(), true)) {
                throw ValidationException::withMessages([
                    'status' => "Status pesanan barang tidak dapat diubah dari \"{$order->status_label}\" ke status yang dipilih.",
                ]);
            }

            if ($status === 'cancelled') {
                foreach ($order->items()->whereNotNull('product_id')->get() as $item) {
                    Product::whereKey($item->product_id)->increment('stock', $item->quantity);
                }
            }

            $order->update(['status' => $status, 'status_changed_at' => now()]);

            return $order;
        });
    }

    private function generateOrderNumber(): string
    {
        do {
            $orderNumber = 'CT-'.date('Ymd').'-'.strtoupper(Str::random(5));
        } while (Order::where('order_number', $orderNumber)->exists());

        return $orderNumber;
    }
}
