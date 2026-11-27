<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('custom_order_details', function (Blueprint $table) {
            $table->json('install_estimate')->nullable()->after('box_estimate');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('custom_order_details', function (Blueprint $table) {
            $table->dropColumn('install_estimate');
        });
    }
};
