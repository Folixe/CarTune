<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    /**
     * Allowed status transitions for inventory (barang) pickup orders.
     *
     * @var array<string, list<string>>
     */
    public const PRODUCT_STATUS_TRANSITIONS = [
        'pending' => ['processing', 'cancelled'],
        'processing' => ['ready_for_pickup', 'cancelled'],
        'ready_for_pickup' => ['completed', 'cancelled'],
        'completed' => [],
        'cancelled' => [],
    ];

    protected $fillable = [
        'user_id',
        'order_number',
        'order_type',
        'workshop_id',
        'queue_number',
        'service_date',
        'pickup_code',
        'status',
        'status_changed_at',
        'subtotal',
        'shipping_cost',
        'total',
        'requires_shipping',
        'shipping_name',
        'shipping_phone',
        'shipping_address',
        'shipping_city',
        'shipping_postal_code',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'queue_number' => 'integer',
            'service_date' => 'date:Y-m-d',
            'subtotal' => 'decimal:2',
            'shipping_cost' => 'decimal:2',
            'total' => 'decimal:2',
            'requires_shipping' => 'boolean',
            'status_changed_at' => 'datetime',
        ];
    }

    public function workshop(): BelongsTo
    {
        return $this->belongsTo(Workshop::class);
    }

    public function isProductOrder(): bool
    {
        return $this->order_type === 'product';
    }

    /**
     * Statuses an admin may move this inventory order to next.
     *
     * @return list<string>
     */
    public function nextProductStatuses(): array
    {
        return self::PRODUCT_STATUS_TRANSITIONS[$this->status] ?? [];
    }

    public function getFormattedQueueNumberAttribute(): ?string
    {
        return DailyQueueSequence::formatQueueNumber($this->queue_number);
    }

    public function getCustomerNameAttribute(): string
    {
        return $this->shipping_name ?: ($this->user?->name ?? '-');
    }

    public function getCustomerPhoneAttribute(): ?string
    {
        return $this->shipping_phone ?: $this->user?->phone;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function workshopBooking(): HasOne
    {
        return $this->hasOne(WorkshopBooking::class);
    }

    public function customDetail(): HasOne
    {
        return $this->hasOne(CustomOrderDetail::class);
    }

    public function quotes(): HasMany
    {
        return $this->hasMany(CustomOrderQuote::class)->orderByDesc('revision');
    }

    public function activeQuote(): HasOne
    {
        return $this->hasOne(CustomOrderQuote::class)->ofMany('revision', 'max');
    }

    public function acceptedQuote(): HasOne
    {
        return $this->hasOne(CustomOrderQuote::class)->where('status', 'accepted');
    }

    public function isCustom(): bool
    {
        return $this->order_type === 'custom';
    }

    public function isServiceOrder(): bool
    {
        return ! in_array($this->order_type, ['custom', 'product'], true);
    }

    public function isPriceDetermined(): bool
    {
        if ($this->isCustom()) {
            return (float) $this->total > 0 && $this->acceptedQuote()->exists();
        }

        return true;
    }

    public function canAcceptPayment(): bool
    {
        if ($this->isProductOrder()) {
            return false;
        }

        if ($this->isServiceOrder()) {
            return true;
        }

        return $this->isPriceDetermined();
    }

    public function getOrderTypeLabelAttribute(): string
    {
        return match ($this->order_type) {
            'custom' => 'Custom',
            'product' => 'Barang',
            default => 'Layanan',
        };
    }

    public function getOrderTypeBadgeClassAttribute(): string
    {
        return match ($this->order_type) {
            'custom' => 'bg-purple-500/15 text-purple-300 border-purple-500/30',
            'product' => 'bg-sky-500/15 text-sky-300 border-sky-500/30',
            default => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30',
        };
    }

    public function hasService(): bool
    {
        return $this->items->contains(fn (OrderItem $item) => $item->isService());
    }

    public function isHybrid(): bool
    {
        $hasProduct = $this->items->contains(fn (OrderItem $item) => $item->isProduct());
        $hasService = $this->items->contains(fn (OrderItem $item) => $item->isService());

        return $hasProduct && $hasService;
    }

    public function isProductOnly(): bool
    {
        return $this->items->every(fn (OrderItem $item) => $item->isProduct());
    }

    public function isServiceOnly(): bool
    {
        return $this->items->every(fn (OrderItem $item) => $item->isService());
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => $this->isCustom() ? 'Menunggu Review' : 'Menunggu Konfirmasi',
            'pending_payment' => 'Menunggu Pembayaran',
            'paid' => 'Sudah Dibayar',
            'processing' => 'Diproses',
            'ready_for_pickup' => 'Siap Diambil',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            default => ucfirst(str_replace('_', ' ', $this->status)),
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'bg-amber-500/15 text-amber-300 border-amber-500/30',
            'pending_payment' => 'bg-amber-500/15 text-amber-300 border-amber-500/30',
            'paid' => 'bg-sky-500/15 text-sky-300 border-sky-500/30',
            'processing' => 'bg-indigo-500/15 text-indigo-300 border-indigo-500/30',
            'ready_for_pickup' => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30',
            'completed' => 'bg-zinc-800 text-zinc-300 border-white/10',
            'cancelled' => 'bg-rose-500/15 text-rose-300 border-rose-500/30',
            default => 'bg-zinc-800 text-zinc-300 border-white/10',
        };
    }

    public function getRouteKeyName(): string
    {
        return 'order_number';
    }
}
