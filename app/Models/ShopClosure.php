<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ShopClosure extends Model
{
    use HasFactory;

    protected $table = 'shop_closures';

    protected $fillable = [
        'date',
        'reason',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date:Y-m-d',
        ];
    }

    /**
     * Check if a specific date is closed.
     */
    public static function isDateClosed($date): bool
    {
        $dateStr = Carbon::parse($date)->toDateString();
        return static::where('date', $dateStr)->exists();
    }

    /**
     * Get closure record for a specific date if exists.
     */
    public static function getClosureForDate($date): ?self
    {
        $dateStr = Carbon::parse($date)->toDateString();
        return static::where('date', $dateStr)->first();
    }

    /**
     * Check if today is a shop closure date.
     */
    public static function isTodayClosed(): bool
    {
        return static::isDateClosed(now()->toDateString());
    }

    /**
     * Get today's closure record if exists.
     */
    public static function getTodayClosure(): ?self
    {
        return static::getClosureForDate(now()->toDateString());
    }

    /**
     * Get conflicting workshop bookings on this closed date.
     */
    public function conflictingBookings()
    {
        $dateStr = Carbon::parse($this->date)->toDateString();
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

    /**
     * Conflicting bookings count.
     */
    public function getConflictsCountAttribute(): int
    {
        return $this->conflictingBookings()->count();
    }
}
