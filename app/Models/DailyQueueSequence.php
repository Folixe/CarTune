<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class DailyQueueSequence extends Model
{
    use HasFactory;

    protected $table = 'daily_queue_sequences';

    protected $fillable = [
        'queue_date',
        'last_number',
    ];

    protected function casts(): array
    {
        return [
            'queue_date' => 'date:Y-m-d',
            'last_number' => 'integer',
        ];
    }

    /**
     * Atomically generate the next sequential queue number for a given service date.
     * Guaranteed safe against concurrent requests using row-level locking.
     */
    public static function generateNext(string $serviceDate): int
    {
        // 1. Ensure the sequence record exists for this service date without throwing duplicate error
        DB::table('daily_queue_sequences')->insertOrIgnore([
            'queue_date' => $serviceDate,
            'last_number' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Lock the specific date row exclusively for update
        $row = DB::table('daily_queue_sequences')
            ->where('queue_date', $serviceDate)
            ->lockForUpdate()
            ->first();

        $nextNumber = ($row ? (int) $row->last_number : 0) + 1;

        // 3. Increment the sequence counter
        DB::table('daily_queue_sequences')
            ->where('queue_date', $serviceDate)
            ->update([
                'last_number' => $nextNumber,
                'updated_at' => now(),
            ]);

        return $nextNumber;
    }

    /**
     * Format the queue number with standard 3-digit padding (e.g. 001, 002, 1000).
     */
    public static function formatQueueNumber(?int $number): ?string
    {
        if ($number === null || $number <= 0) {
            return null;
        }

        return str_pad((string) $number, 3, '0', STR_PAD_LEFT);
    }
}

