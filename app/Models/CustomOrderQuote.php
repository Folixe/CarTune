<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomOrderQuote extends Model
{
    protected $fillable = [
        'order_id',
        'revision',
        'amount',
        'estimated_work_days',
        'scope_summary',
        'admin_notes',
        'customer_notes',
        'status',
        'created_by',
        'sent_at',
        'responded_at',
    ];

    protected function casts(): array
    {
        return [
            'estimated_work_days' => 'integer',
            'revision' => 'integer',
            'amount' => 'decimal:2',
            'sent_at' => 'datetime',
            'responded_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function isSent(): bool
    {
        return $this->status === 'sent';
    }

    public function isAccepted(): bool
    {
        return $this->status === 'accepted';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'sent' => 'Menunggu Persetujuan Pelanggan',
            'accepted' => 'Disetujui Pelanggan',
            'rejected' => 'Ditolak / Minta Revisi',
            'superseded' => 'Digantikan Revisi Baru',
            default => ucfirst($this->status),
        };
    }
}
