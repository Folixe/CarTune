<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * An item in a customer's inventory (barang) cart, kept apart from the service cart.
 */
class ProductCartItem extends Model
{
    protected $fillable = [
        'product_id',
        'quantity',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Whether the item can still be ordered as it stands in the cart.
     */
    public function isOrderable(): bool
    {
        return $this->product !== null && $this->product->isOrderable() && $this->quantity <= $this->product->stock;
    }

    public function getSubtotalAttribute(): float
    {
        return (float) ($this->product?->price ?? 0) * $this->quantity;
    }
}
