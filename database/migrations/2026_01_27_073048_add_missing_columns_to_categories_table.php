<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            // Add description column
            if (!Schema::hasColumn('categories', 'description')) {
                $table->text('description')->nullable()->after('slug');
            }
            
            // Add parent_category_id column (self-referencing)
            if (!Schema::hasColumn('categories', 'parent_category_id')) {
                $table->foreignId('parent_category_id')->nullable()->constrained('categories')->onDelete('cascade')->after('description');
            }
            
            // Add is_active column
            if (!Schema::hasColumn('categories', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('parent_category_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropForeign(['parent_category_id']);
            $table->dropColumn(['description', 'parent_category_id', 'is_active']);
        });
    }
};