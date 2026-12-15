<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CustomOrderDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'vehicle_brand',
        'vehicle_model',
        'vehicle_year',
        'vehicle_type',
        'vehicle_type_other',
        'custom_type',
        'custom_type_other',
        'description',
        'budget_range',
        'box_estimate',
        'install_estimate',
    ];

    protected function casts(): array
    {
        return [
            'vehicle_year' => 'integer',
            'box_estimate' => 'array',
            'box_training_example' => 'array',
            'install_estimate' => 'array',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(CustomOrderImage::class);
    }

    public function getVehicleFullTitleAttribute(): string
    {
        $year = $this->vehicle_year ? " ({$this->vehicle_year})" : '';

        return "{$this->vehicle_brand} {$this->vehicle_model}{$year}";
    }

    public function getVehicleTypeLabelAttribute(): string
    {
        return match ($this->vehicle_type) {
            'mobil_pribadi' => 'Mobil Pribadi',
            'mobil_niaga' => 'Mobil Niaga',
            'lainnya' => $this->vehicle_type_other ? "Lainnya ({$this->vehicle_type_other})" : 'Lainnya',
            default => ucfirst(str_replace('_', ' ', $this->vehicle_type ?? '-')),
        };
    }

    public function getCustomTypeLabelAttribute(): string
    {
        return match ($this->custom_type) {
            'boks_subwoofer' => 'Boks Subwoofer',
            'custom_audio' => 'Custom Audio',
            'upgrade_audio' => 'Upgrade Audio',
            'custom_interior' => 'Custom Interior',
            'soundproofing' => 'Soundproofing / Peredam',
            'instalasi_perangkat' => 'Instalasi Perangkat Audio',
            'tuning_dsp' => 'Tuning DSP & Kalibrasi RTA',
            'aksesori_kamera' => 'Kamera 360°, Dashcam & Ambient Light',
            'lainnya' => $this->custom_type_other ? "Lainnya ({$this->custom_type_other})" : 'Lainnya',
            default => ucfirst(str_replace('_', ' ', $this->custom_type ?? '-')),
        };
    }

    public function getBudgetRangeLabelAttribute(): string
    {
        return match ($this->budget_range) {
            'under_3m' => 'Di bawah Rp3.000.000',
            '3m_5m' => 'Rp3.000.000 – Rp5.000.000',
            '5m_10m' => 'Rp5.000.000 – Rp10.000.000',
            '10m_20m' => 'Rp10.000.000 – Rp20.000.000',
            'above_20m' => 'Di atas Rp20.000.000',
            'undecided' => 'Belum menentukan budget',
            default => $this->budget_range ?: 'Belum ditentukan',
        };
    }
}
