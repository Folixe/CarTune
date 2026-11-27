<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('pickup_code', 20)->nullable()->unique()->after('order_number');
        });

        // Safely backfill any existing historical orders with unique pickup codes
        $existingOrders = DB::table('orders')->whereNull('pickup_code')->get();
        if ($existingOrders->isNotEmpty()) {
            $chars = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';
            $maxIndex = strlen($chars) - 1;
            $usedCodes = [];

            foreach ($existingOrders as $order) {
                do {
                    $code = '';
                    for ($i = 0; $i < 6; $i++) {
                        $code .= $chars[random_int(0, $maxIndex)];
                    }
                } while (in_array($code, $usedCodes) || DB::table('orders')->where('pickup_code', $code)->exists());

                $usedCodes[] = $code;
                DB::table('orders')->where('id', $order->id)->update(['pickup_code' => $code]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('pickup_code');
        });
    }
};
