<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $isMysql = DB::getDriverName() === 'mysql';

        // 1. cart_items composite unique indexes
        if ($isMysql) {
            $cartIndexes = collect(DB::select('SHOW INDEX FROM cart_items'))->pluck('Key_name')->all();
            Schema::table('cart_items', function (Blueprint $table) use ($cartIndexes) {
                if (!in_array('cart_items_cart_id_product_id_unique', $cartIndexes)) {
                    $table->unique(['cart_id', 'product_id'], 'cart_items_cart_id_product_id_unique');
                }
                if (!in_array('cart_items_cart_id_service_id_unique', $cartIndexes)) {
                    $table->unique(['cart_id', 'service_id'], 'cart_items_cart_id_service_id_unique');
                }
            });
        } else {
            Schema::table('cart_items', function (Blueprint $table) {
                $table->unique(['cart_id', 'product_id'], 'cart_items_cart_id_product_id_unique');
                $table->unique(['cart_id', 'service_id'], 'cart_items_cart_id_service_id_unique');
            });
        }

        // 2. MySQL-specific constraints & FK adjustments
        if ($isMysql) {
            // Adjust order_items foreign keys to RESTRICT
            // MySQL 8 forbids CHECK constraints on columns referencing ON DELETE SET NULL (Error 3823)
            $orderFks = collect(DB::select("
                SELECT CONSTRAINT_NAME, DELETE_RULE 
                FROM information_schema.REFERENTIAL_CONSTRAINTS 
                WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = 'order_items'
            "))->keyBy('CONSTRAINT_NAME');

            if (isset($orderFks['order_items_product_id_foreign']) && $orderFks['order_items_product_id_foreign']->DELETE_RULE === 'SET NULL') {
                DB::statement('ALTER TABLE order_items DROP FOREIGN KEY order_items_product_id_foreign');
                DB::statement('ALTER TABLE order_items ADD CONSTRAINT order_items_product_id_foreign FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE RESTRICT');
            }

            if (isset($orderFks['order_items_service_id_foreign']) && $orderFks['order_items_service_id_foreign']->DELETE_RULE === 'SET NULL') {
                DB::statement('ALTER TABLE order_items DROP FOREIGN KEY order_items_service_id_foreign');
                DB::statement('ALTER TABLE order_items ADD CONSTRAINT order_items_service_id_foreign FOREIGN KEY (service_id) REFERENCES services (id) ON DELETE RESTRICT');
            }

            // Add CHECK constraints enforcing mutual exclusivity on cart_items and order_items
            $checkConstraints = collect(DB::select("
                SELECT CONSTRAINT_NAME 
                FROM information_schema.TABLE_CONSTRAINTS 
                WHERE CONSTRAINT_SCHEMA = DATABASE() AND CONSTRAINT_TYPE = 'CHECK'
            "))->pluck('CONSTRAINT_NAME')->all();

            if (!in_array('chk_cart_items_item_type', $checkConstraints)) {
                DB::statement('ALTER TABLE cart_items ADD CONSTRAINT chk_cart_items_item_type CHECK (((product_id IS NOT NULL AND service_id IS NULL) OR (product_id IS NULL AND service_id IS NOT NULL)))');
            }

            if (!in_array('chk_order_items_item_type', $checkConstraints)) {
                DB::statement('ALTER TABLE order_items ADD CONSTRAINT chk_order_items_item_type CHECK (((product_id IS NOT NULL AND service_id IS NULL) OR (product_id IS NULL AND service_id IS NOT NULL)))');
            }
        }
    }

    public function down(): void
    {
        $isMysql = DB::getDriverName() === 'mysql';

        if ($isMysql) {
            $checkConstraints = collect(DB::select("
                SELECT CONSTRAINT_NAME 
                FROM information_schema.TABLE_CONSTRAINTS 
                WHERE CONSTRAINT_SCHEMA = DATABASE() AND CONSTRAINT_TYPE = 'CHECK'
            "))->pluck('CONSTRAINT_NAME')->all();

            if (in_array('chk_cart_items_item_type', $checkConstraints)) {
                DB::statement('ALTER TABLE cart_items DROP CHECK chk_cart_items_item_type');
            }

            if (in_array('chk_order_items_item_type', $checkConstraints)) {
                DB::statement('ALTER TABLE order_items DROP CHECK chk_order_items_item_type');
            }

            // Revert order_items foreign keys back to SET NULL
            DB::statement('ALTER TABLE order_items DROP FOREIGN KEY order_items_product_id_foreign');
            DB::statement('ALTER TABLE order_items DROP FOREIGN KEY order_items_service_id_foreign');
            DB::statement('ALTER TABLE order_items ADD CONSTRAINT order_items_product_id_foreign FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE SET NULL');
            DB::statement('ALTER TABLE order_items ADD CONSTRAINT order_items_service_id_foreign FOREIGN KEY (service_id) REFERENCES services (id) ON DELETE SET NULL');

            $cartIndexes = collect(DB::select('SHOW INDEX FROM cart_items'))->pluck('Key_name')->all();
            Schema::table('cart_items', function (Blueprint $table) use ($cartIndexes) {
                if (in_array('cart_items_cart_id_product_id_unique', $cartIndexes)) {
                    $table->dropUnique('cart_items_cart_id_product_id_unique');
                }
                if (in_array('cart_items_cart_id_service_id_unique', $cartIndexes)) {
                    $table->dropUnique('cart_items_cart_id_service_id_unique');
                }
            });
        } else {
            Schema::table('cart_items', function (Blueprint $table) {
                $table->dropUnique('cart_items_cart_id_product_id_unique');
                $table->dropUnique('cart_items_cart_id_service_id_unique');
            });
        }
    }
};
