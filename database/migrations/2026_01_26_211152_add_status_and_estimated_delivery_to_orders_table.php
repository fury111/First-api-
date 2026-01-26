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
        // For MySQL, we need to use DB::statement to modify enum
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE orders MODIFY COLUMN order_status ENUM('pending', 'pending_admin_approval', 'delivered', 'cancelled') DEFAULT 'pending'");
        
        Schema::table('orders', function (Blueprint $table) {
            // Add estimated_delivery field
            $table->date('estimated_delivery')->nullable()->after('order_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('estimated_delivery');
        });
        
        // Revert enum back to original
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE orders MODIFY COLUMN order_status ENUM('pending', 'delivered', 'cancelled') DEFAULT 'pending'");
    }
};
