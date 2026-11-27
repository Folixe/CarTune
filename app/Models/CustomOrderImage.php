<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class CustomOrderImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'custom_order_detail_id',
        'image_path',
        'original_name',
    ];

    public function customOrderDetail(): BelongsTo
    {
        return $this->belongsTo(CustomOrderDetail::class);
    }

    public function getImageUrlAttribute(): string
    {
        return Storage::disk('public')->url($this->image_path);
    }
}

