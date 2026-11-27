<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkshopBooking extends Model
{
    use HasFactory;

    protected $table = 'workshop_bookings';

    protected $fillable = [
        'order_id',
        'workshop_slot_id',
        'service_id',
        'service_name',
        'queue_number',
        'start_date',
        'end_date',
        'booking_date',
        'estimated_duration_min',
        'estimated_duration_max',
        'duration_days',
        'vehicle_type',
        'start_time',
        'end_time',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'queue_number' => 'integer',
            'start_date' => 'date:Y-m-d',
            'end_date' => 'date:Y-m-d',
            'booking_date' => 'date:Y-m-d',
            'estimated_duration_min' => 'integer',
            'estimated_duration_max' => 'integer',
            'duration_days' => 'integer',
        ];
    }

    public function getFormattedQueueNumberAttribute(): ?string
    {
        return DailyQueueSequence::formatQueueNumber($this->queue_number);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function slot(): BelongsTo
    {
        return $this->belongsTo(WorkshopSlot::class, 'workshop_slot_id')->withTrashed();
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Scope a query to only include active workshop bookings.
     * Excludes cancelled, completed, and rejected bookings,
     * as well as bookings belonging to cancelled or completed orders.
     */
    public function scopeActive($query)
    {
        return $query->whereNotIn('status', ['cancelled', 'completed', 'rejected'])
            ->whereDoesntHave('order', function ($q) {
                $q->whereIn('status', ['cancelled', 'completed']);
            });
    }

    public function getTimeRangeAttribute(): string
    {
        if (!$this->start_time || !$this->end_time) {
            return 'Sesuai Jam Operasional';
        }
        $start = substr($this->start_time, 0, 5);
        $end = substr($this->end_time, 0, 5);
        return "{$start} - {$end} WIB";
    }

    public function getDateRangeLabelAttribute(): string
    {
        $start = $this->start_date ?: $this->booking_date;
        $end = $this->end_date ?: $start;

        if (!$start) {
            return '-';
        }

        if ($start->isSameDay($end)) {
            return $start->translatedFormat('l, d F Y');
        }

        $days = $this->duration_days ?: ($start->diffInDays($end) + 1);
        return $start->translatedFormat('d M Y') . ' – ' . $end->translatedFormat('d M Y') . " ({$days} hari)";
    }

    /**
     * Check if any date in this booking's date range is on a shop closure date.
     */
    public function isConflictWithClosure(): bool
    {
        $start = $this->start_date ? $this->start_date->toDateString() : ($this->booking_date ? $this->booking_date->toDateString() : null);
        $end = $this->end_date ? $this->end_date->toDateString() : $start;

        if (!$start) {
            return false;
        }

        return ShopClosure::whereDate('date', '>=', $start)
            ->whereDate('date', '<=', $end)
            ->exists();
    }

    public function getClosureReasonAttribute(): ?string
    {
        $start = $this->start_date ? $this->start_date->toDateString() : ($this->booking_date ? $this->booking_date->toDateString() : null);
        $end = $this->end_date ? $this->end_date->toDateString() : $start;

        if (!$start) {
            return null;
        }

        $closure = ShopClosure::whereDate('date', '>=', $start)
            ->whereDate('date', '<=', $end)
            ->first();

        return $closure?->reason;
    }
}
