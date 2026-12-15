<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('workshops', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('address');
            $table->string('phone', 30)->nullable();
            $table->string('opening_hours')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('workshop_id')->nullable()->after('category_id')->constrained()->nullOnDelete();
        });

        $this->assignExistingProductsToDefaultWorkshop();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropConstrainedForeignId('workshop_id');
        });

        Schema::dropIfExists('workshops');
    }

    /**
     * Existing products stay orderable: they are picked up at the current workshop from the store settings.
     */
    private function assignExistingProductsToDefaultWorkshop(): void
    {
        if (! DB::table('products')->exists()) {
            return;
        }

        $settings = DB::table('business_settings')->pluck('value', 'key');
        $workshopId = DB::table('workshops')->insertGetId([
            'name' => $settings['shop_tagline'] ?? 'SCA Audio Purwokerto',
            'address' => $settings['shop_address'] ?? 'Jl. Moch. Besar No. 12, Kutasari, Purwokerto, Jawa Tengah',
            'phone' => $settings['whatsapp_number'] ?? null,
            'opening_hours' => $settings['operating_hours'] ?? null,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('products')->whereNull('workshop_id')->update(['workshop_id' => $workshopId]);
    }
};
