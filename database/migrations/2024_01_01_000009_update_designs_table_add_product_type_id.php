<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('designs', function (Blueprint $table) {
            // Drop the old foreign key if it exists
            $table->dropForeign(['design_category_id']);
            
            // Drop the old column
            $table->dropColumn('design_category_id');
            
            // Add the new product_type_id column
            $table->foreignId('product_type_id')->nullable()->constrained('product_types')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('designs', function (Blueprint $table) {
            // Drop the new foreign key
            $table->dropForeign(['product_type_id']);
            
            // Drop the new column
            $table->dropColumn('product_type_id');
            
            // Re-add the old column
            $table->foreignId('design_category_id')->nullable()->constrained('design_categories')->onDelete('set null');
        });
    }
};
