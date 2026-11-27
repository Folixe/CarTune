<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    /**
     * Mass assignable attributes.
     * Sensitive fields (payment_status, verified_by, verified_at, rejection_reason)
     * are strictly protected and managed only via dedicated server-side flows.
     */
    protected $fillable = [
        'order_id',
        'bank_account_id',
        'bank_name',
        'account_name',
        'account_number',
        'qris_id',
        'payment_method',
        'amount',
        'proof_path',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'paid_at' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function bankAccount(): BelongsTo
    {
        return $this->belongsTo(BankAccount::class)->withTrashed();
    }

    public function qris(): BelongsTo
    {
        return $this->belongsTo(Qris::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function isPending(): bool
    {
        return $this->payment_status === 'pending';
    }

    public function isWaitingVerification(): bool
    {
        return $this->payment_status === 'waiting_verification';
    }

    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    public function isRejected(): bool
    {
        return $this->payment_status === 'rejected';
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->payment_status) {
            'pending' => 'Menunggu Pembayaran',
            'waiting_verification' => 'Menunggu Verifikasi',
            'paid' => 'Pembayaran Berhasil',
            'rejected' => 'Pembayaran Ditolak',
            default => ucfirst(str_replace('_', ' ', $this->payment_status ?? '')),
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->payment_status) {
            'pending' => 'bg-amber-500/15 text-amber-300 border-amber-500/30',
            'waiting_verification' => 'bg-sky-500/15 text-sky-300 border-sky-500/30',
            'paid' => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30',
            'rejected' => 'bg-rose-500/15 text-rose-300 border-rose-500/30',
            default => 'bg-zinc-500/15 text-zinc-400 border-zinc-500/30',
        };
    }

    public function isTransfer(): bool
    {
        return $this->payment_method === 'transfer';
    }

    public function isCash(): bool
    {
        return $this->payment_method === 'cash';
    }

    public function getMethodLabelAttribute(): string
    {
        return match ($this->payment_method) {
            'transfer' => 'Transfer Bank',
            'cash' => 'Tunai (Cash)',
            'qris' => 'QRIS (Legacy)',
            default => ucfirst($this->payment_method ?? 'transfer'),
        };
    }
}
