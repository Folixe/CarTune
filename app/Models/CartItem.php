<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    protected $fillable = [
        'cart_id',
        'product_id',
        'service_id',
        'quantity',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
        ];
    }

    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function isProduct(): bool
    {
        return !is_null($this->product_id);
    }

    public function isService(): bool
    {
        return !is_null($this->service_id);
    }

    public function getItemTypeAttribute(): string
    {
        return $this->isProduct() ? 'product' : 'service';
    }

    public function getNameAttribute(): string
    {
        if ($this->isProduct()) {
            return $this->product?->name ?? 'Produk';
        }
        return $this->service?->name ?? 'Layanan';
    }

    public function getUnitPriceAttribute(): float
    {
        if ($this->isProduct()) {
            return (float) ($this->product?->price ?? 0);
        }
        return (float) ($this->service?->price ?? 0);
    }

    public function getSubtotalAttribute(): float
    {
        return $this->unit_price * $this->quantity;
    }
}
