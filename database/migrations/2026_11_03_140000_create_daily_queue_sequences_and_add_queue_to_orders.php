<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Daily queue sequence table for concurrency protection
        Schema::create('daily_queue_sequences', function (Blueprint $table) {
            $table->id();
            $table->date('queue_date')->unique();
            $table->unsignedInteger('last_number')->default(0);
            $table->timestamps();
        });

        // 2. Add queue_number and service_date to orders table
        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedInteger('queue_number')->nullable()->after('order_number');
            $table->date('service_date')->nullable()->after('queue_number')->index();
            $table->index(['service_date', 'queue_number']);
        });

        // 3. Add queue_number to workshop_bookings table
        Schema::table('workshop_bookings', function (Blueprint $table) {
            $table->unsignedInteger('queue_number')->nullable()->after('service_name');
        });
    }

    public function down(): void
    {
        Schema::table('workshop_bookings', function (Blueprint $table) {
            $table->dropColumn('queue_number');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['service_date', 'queue_number']);
            $table->dropColumn(['queue_number', 'service_date']);
        });

        Schema::dropIfExists('daily_queue_sequences');
    }
};

