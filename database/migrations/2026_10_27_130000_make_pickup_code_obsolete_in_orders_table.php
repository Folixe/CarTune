<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Makes pickup_code obsolete and drops the unique constraint to ensure
     * historical compatibility while allowing new orders to omit the code safely.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Drop unique index if it exists
            try {
                $table->dropUnique(['pickup_code']);
            } catch (\Throwable $e) {
                // Ignore if unique index was already absent or different name
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            try {
                $table->unique('pickup_code');
            } catch (\Throwable $e) {
                // Ignore
            }
        });
    }
};
