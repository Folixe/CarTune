<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cart extends Model
{
    protected $fillable = [
        'user_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function totalQuantity(): int
    {
        return (int) $this->items->sum('quantity');
    }

    public function subtotal(): float
    {
        return (float) $this->items->sum(function (CartItem $item) {
            return $item->subtotal;
        });
    }

    public function requiresShipping(): bool
    {
        return $this->items->contains(fn (CartItem $item) => $item->isProduct());
    }

    public function isHybrid(): bool
    {
        $hasProduct = $this->items->contains(fn (CartItem $item) => $item->isProduct());
        $hasService = $this->items->contains(fn (CartItem $item) => $item->isService());

        return $hasProduct && $hasService;
    }

    public function hasService(): bool
    {
        return $this->items->contains(fn (CartItem $item) => $item->isService());
    }
}
