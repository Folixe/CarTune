<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Master Data Shop Closures (Toko Libur / Tutup)
        Schema::create('shop_closures', function (Blueprint $table) {
            $table->id();
            $table->date('date')->unique();
            $table->string('reason');
            $table->timestamps();
        });

        // 2. Master Data Workshop Slots
        Schema::create('workshop_slots', function (Blueprint $table) {
            $table->id();
            $table->date('date')->index();
            $table->string('start_time', 10); // e.g. '09:00'
            $table->string('end_time', 10);   // e.g. '11:00'
            $table->unsignedInteger('capacity')->default(2);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['date', 'is_active']);
        });

        // 3. Workshop Bookings (Hubungan Order Service ke Slot)
        Schema::create('workshop_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->unique()->constrained('orders')->cascadeOnDelete();
            $table->foreignId('workshop_slot_id')->constrained('workshop_slots')->cascadeOnDelete();
            $table->date('booking_date')->index();
            $table->string('start_time', 10);
            $table->string('end_time', 10);
            $table->string('status')->default('confirmed')->index();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workshop_bookings');
        Schema::dropIfExists('workshop_slots');
        Schema::dropIfExists('shop_closures');
    }
};
