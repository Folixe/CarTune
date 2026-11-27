<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Service extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'category',
        'description',
        'image_path',
        'price',
        'pricing_type',
        'duration_minutes',
        'duration_days_min',
        'duration_days_max',
        'duration_unit',
        'daily_capacity',
        'vehicle_type_options',
        'requires_booking',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'duration_minutes' => 'integer',
            'duration_days_min' => 'integer',
            'duration_days_max' => 'integer',
            'daily_capacity' => 'integer',
            'requires_booking' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function imageUrl(): ?string
    {
        if ($this->image_path) {
            return Storage::disk('public')->url($this->image_path);
        }

        $path = 'images/services/'.basename((string) $this->slug).'.webp';

        return is_file(public_path($path)) ? asset($path) : null;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function isFixedPrice(): bool
    {
        return $this->pricing_type === 'fixed';
    }

    public function isCustomPrice(): bool
    {
        return $this->pricing_type === 'custom';
    }

    public function getDurationLabelAttribute(): string
    {
        $min = $this->duration_days_min ?: 1;
        $max = $this->duration_days_max ?: $min;
        $unit = $this->duration_unit ?: 'hari';

        if ($min === $max) {
            return "{$min} ".ucfirst($unit);
        }

        return "{$min} – {$max} ".ucfirst($unit);
    }

    public function getVehicleTypesListAttribute(): array
    {
        if ($this->vehicle_type_options) {
            $options = array_map('trim', explode(',', $this->vehicle_type_options));

            return array_filter($options);
        }

        $masterTypes = VehicleType::active()->orderBy('name')->pluck('name')->toArray();
        if (! empty($masterTypes)) {
            return $masterTypes;
        }

        return [
            'Mobil Pribadi (Sedan/Hatchback/SUV/MPV)',
            'Mobil Niaga (Hiace/Elf/Blind Van)',
        ];
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function workshopBookings(): HasMany
    {
        return $this->hasMany(WorkshopBooking::class);
    }
}
