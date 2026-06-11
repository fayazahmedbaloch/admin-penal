<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->string('customer_name');
            $table->string('phone_number');
            $table->enum('product_type', ['Hat', 'Hoodie', 'Sweatshirt', 'Other']);
            $table->string('product_size');
            $table->foreignId('design_id')->nullable()->constrained()->onDelete('set null');
            $table->string('color_1');
            $table->string('color_2');
            $table->string('name_on_product')->nullable();
            $table->text('special_instructions')->nullable();
            $table->enum('status', ['pending', 'in_production', 'completed', 'picked_up', 'cancelled'])->default('pending');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('picked_up_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('status');
            $table->index('order_number');
            $table->index('phone_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
