<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Update services table for duration and daily capacity configuration
        Schema::table('services', function (Blueprint $table) {
            $table->unsignedInteger('duration_days_min')->default(1);
            $table->unsignedInteger('duration_days_max')->default(1);
            $table->string('duration_unit', 20)->default('hari');
            $table->unsignedInteger('daily_capacity')->default(1);
            $table->string('vehicle_type_options')->nullable();
        });

        // 2. Update workshop_slots to allow daily capacity configuration
        Schema::table('workshop_slots', function (Blueprint $table) {
            $table->string('start_time', 10)->nullable()->change();
            $table->string('end_time', 10)->nullable()->change();
            $table->string('notes')->nullable();
        });

        // 3. Update workshop_bookings for multi-day date range and snapshots
        Schema::table('workshop_bookings', function (Blueprint $table) {
            $table->foreignId('workshop_slot_id')->nullable()->change();
            $table->foreignId('service_id')->nullable()->constrained('services')->nullOnDelete();
            $table->string('service_name')->nullable();
            $table->date('start_date')->nullable()->index();
            $table->date('end_date')->nullable()->index();
            $table->unsignedInteger('estimated_duration_min')->default(1);
            $table->unsignedInteger('estimated_duration_max')->default(1);
            $table->unsignedInteger('duration_days')->default(1);
            $table->string('vehicle_type')->nullable();
            $table->string('start_time', 10)->nullable()->change();
            $table->string('end_time', 10)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('workshop_bookings', function (Blueprint $table) {
            $table->dropForeign(['service_id']);
            $table->dropColumn([
                'service_id',
                'service_name',
                'start_date',
                'end_date',
                'estimated_duration_min',
                'estimated_duration_max',
                'duration_days',
                'vehicle_type',
            ]);
        });

        Schema::table('workshop_slots', function (Blueprint $table) {
            $table->dropColumn(['notes']);
        });

        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn([
                'duration_days_min',
                'duration_days_max',
                'duration_unit',
                'daily_capacity',
                'vehicle_type_options',
            ]);
        });
    }
};
