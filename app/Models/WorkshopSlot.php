<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class WorkshopSlot extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'workshop_slots';

    protected $fillable = [
        'date',
        'start_time',
        'end_time',
        'capacity',
        'is_active',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date:Y-m-d',
            'capacity' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(WorkshopBooking::class, 'workshop_slot_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFutureOrToday($query)
    {
        return $query->where('date', '>=', now()->toDateString());
    }

    // ==========================================
    // STATIC HELPERS FOR WORKSHOP CAPACITY & RANGE
    // ==========================================

    public static function getDailyCapacity($date): int
    {
        $dateStr = Carbon::parse($date)->toDateString();
        $slot = static::where('date', $dateStr)->first();
        return $slot ? (int) $slot->capacity : 3; // Default 3 mobil/hari jika belum diatur khusus
    }

    public static function isDateActive($date): bool
    {
        $dateStr = Carbon::parse($date)->toDateString();
        $slot = static::where('date', $dateStr)->first();
        if ($slot && !$slot->is_active) {
            return false;
        }
        return true;
    }

    public static function getBookingsQueryForDate($date)
    {
        $dateStr = Carbon::parse($date)->toDateString();
        return WorkshopBooking::where('status', '!=', 'cancelled')
            ->where(function ($q) use ($dateStr) {
                $q->where(function ($sub) use ($dateStr) {
                    $sub->whereNotNull('start_date')
                        ->whereDate('start_date', '<=', $dateStr)
                        ->whereDate('end_date', '>=', $dateStr);
                })->orWhere(function ($sub) use ($dateStr) {
                    $sub->whereNull('start_date')
                        ->whereDate('booking_date', $dateStr);
                });
            });
    }

    public static function getBookedCountForDate($date): int
    {
        return static::getBookingsQueryForDate($date)->count();
    }

    public static function getAvailableCapacityForDate($date): int
    {
        $cap = static::getDailyCapacity($date);
        $used = static::getBookedCountForDate($date);
        return max(0, $cap - $used);
    }

    public static function isDateFull($date): bool
    {
        return static::getAvailableCapacityForDate($date) <= 0;
    }

    public static function getDateStatus($date): array
    {
        $dateStr = Carbon::parse($date)->toDateString();
        $closure = ShopClosure::getClosureForDate($dateStr);

        if ($closure) {
            return [
                'status' => 'SHOP_CLOSED',
                'label' => 'Toko Tutup',
                'badge_class' => 'bg-rose-500/15 text-rose-300 border-rose-500/30',
                'reason' => $closure->reason,
                'capacity' => 0,
                'booked' => static::getBookedCountForDate($dateStr),
                'available' => 0,
                'can_book' => false,
            ];
        }

        if (!static::isDateActive($dateStr)) {
            return [
                'status' => 'INACTIVE',
                'label' => 'Bengkel Nonaktif',
                'badge_class' => 'bg-zinc-500/15 text-zinc-400 border-zinc-500/30',
                'reason' => 'Workshop tidak beroperasi pada hari ini',
                'capacity' => 0,
                'booked' => static::getBookedCountForDate($dateStr),
                'available' => 0,
                'can_book' => false,
            ];
        }

        $capacity = static::getDailyCapacity($dateStr);
        $booked = static::getBookedCountForDate($dateStr);
        $available = max(0, $capacity - $booked);

        if ($available <= 0) {
            return [
                'status' => 'FULL',
                'label' => 'Penuh',
                'badge_class' => 'bg-amber-500/15 text-amber-300 border-amber-500/30',
                'reason' => 'Kapasitas hari ini sudah penuh',
                'capacity' => $capacity,
                'booked' => $booked,
                'available' => 0,
                'can_book' => false,
            ];
        }

        return [
            'status' => 'AVAILABLE',
            'label' => 'Tersedia',
            'badge_class' => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30',
            'reason' => null,
            'capacity' => $capacity,
            'booked' => $booked,
            'available' => $available,
            'can_book' => true,
        ];
    }

    /**
     * Validate capacity and closures across a multi-day range.
     */
    public static function validateDateRangeAvailability($startDate, int $durationDays, ?Service $service = null): array
    {
        $durationDays = max(1, $durationDays);
        $start = Carbon::parse($startDate);
        $end = $start->copy()->addDays($durationDays - 1);

        for ($i = 0; $i < $durationDays; $i++) {
            $curr = $start->copy()->addDays($i);
            $currDateStr = $curr->toDateString();

            // 1. Shop closure check
            $closure = ShopClosure::getClosureForDate($currDateStr);
            if ($closure) {
                return [
                    'available' => false,
                    'error_type' => 'shop_closure',
                    'date' => $currDateStr,
                    'reason' => "Jadwal tidak tersedia karena toko tutup pada {$curr->translatedFormat('d F Y')} ({$closure->reason}).",
                ];
            }

            // 2. Active status check
            if (!static::isDateActive($currDateStr)) {
                return [
                    'available' => false,
                    'error_type' => 'inactive',
                    'date' => $currDateStr,
                    'reason' => "Jadwal tidak tersedia karena workshop tidak beroperasi pada {$curr->translatedFormat('d F Y')}.",
                ];
            }

            // 3. Workshop general capacity check
            $dailyCapacity = static::getDailyCapacity($currDateStr);
            $bookedCount = static::getBookedCountForDate($currDateStr);

            if ($bookedCount >= $dailyCapacity) {
                return [
                    'available' => false,
                    'error_type' => 'workshop_full',
                    'date' => $currDateStr,
                    'reason' => "Jadwal tidak tersedia karena kapasitas workshop penuh pada tanggal {$curr->translatedFormat('d F Y')}.",
                ];
            }

            // 4. Service-specific daily capacity check (if service specifies limit)
            if ($service && $service->daily_capacity > 0) {
                $serviceBooked = static::getBookingsQueryForDate($currDateStr)
                    ->where('service_id', $service->id)
                    ->count();

                if ($serviceBooked >= $service->daily_capacity) {
                    return [
                        'available' => false,
                        'error_type' => 'service_capacity_full',
                        'date' => $currDateStr,
                        'reason' => "Jadwal tidak tersedia karena kuota untuk jenis pekerjaan '{$service->name}' sudah penuh pada tanggal {$curr->translatedFormat('d F Y')}.",
                    ];
                }
            }
        }

        return [
            'available' => true,
            'reason' => null,
            'start_date' => $start->toDateString(),
            'end_date' => $end->toDateString(),
            'duration_days' => $durationDays,
        ];
    }

    // ==========================================
    // INSTANCE ACCESSORS (Backward Compatible)
    // ==========================================

    public function bookedCount(): int
    {
        return static::getBookedCountForDate($this->date);
    }

    public function availableCapacity(): int
    {
        return max(0, $this->capacity - $this->bookedCount());
    }

    public function isFull(): bool
    {
        return $this->availableCapacity() <= 0;
    }

    public function isClosed(): bool
    {
        $dateStr = Carbon::parse($this->date)->toDateString();
        return ShopClosure::isDateClosed($dateStr);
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

    public function getStatusLabelAttribute(): string
    {
        return static::getDateStatus($this->date)['label'];
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return static::getDateStatus($this->date)['badge_class'];
    }
}
