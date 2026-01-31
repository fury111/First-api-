<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'estimated_delivery')) {
                $table->dateTime('estimated_delivery')->nullable();
            }
            if (!Schema::hasColumn('orders', 'payment_intent_id')) {
                $table->string('payment_intent_id')->nullable();
            }
        });

        // Update Enum via raw SQL since doctrine/dbal might not be present or reliable for enums
        // Note: We include old and new values to avoid data errors during transition
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE orders MODIFY COLUMN order_status ENUM('pending', 'delivered', 'cancelled', 'pending_admin_approval', 'approved', 'shipped', 'processing') NOT NULL DEFAULT 'pending_admin_approval'");
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['estimated_delivery', 'payment_intent_id']);
        });

        // Reverting enum might cause data loss if rows have new statuses, keeping it strict involves risk.
        // For now, we will leave the enum as extended or revert to original if strictly required.
        // \Illuminate\Support\Facades\DB::statement("ALTER TABLE orders MODIFY COLUMN order_status ENUM('pending', 'delivered', 'cancelled') NOT NULL DEFAULT 'pending'");
    }
};
