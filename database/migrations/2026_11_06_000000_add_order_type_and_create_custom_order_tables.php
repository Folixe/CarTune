<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Add order_type to orders table
        Schema::table('orders', function (Blueprint $table) {
            $table->string('order_type', 30)->default('service')->after('order_number')->index();
        });

        // 2. Create custom_order_details table
        Schema::create('custom_order_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->string('vehicle_brand');
            $table->string('vehicle_model');
            $table->unsignedSmallInteger('vehicle_year')->nullable();
            $table->string('vehicle_type', 50); // mobil_pribadi, mobil_niaga, lainnya
            $table->string('vehicle_type_other')->nullable();
            $table->string('custom_type', 50); // custom_audio, upgrade_audio, custom_interior, soundproofing, instalasi_perangkat, lainnya
            $table->string('custom_type_other')->nullable();
            $table->text('description');
            $table->string('budget_range', 50)->nullable();
            $table->timestamps();
        });

        // 3. Create custom_order_images table
        Schema::create('custom_order_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('custom_order_detail_id')->constrained('custom_order_details')->cascadeOnDelete();
            $table->string('image_path');
            $table->string('original_name')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('custom_order_images');
        Schema::dropIfExists('custom_order_details');
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['order_type']);
            $table->dropColumn('order_type');
        });
    }
};

