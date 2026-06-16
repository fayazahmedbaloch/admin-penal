<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE `product_types` MODIFY `type` VARCHAR(255) NULL');
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE `product_types` MODIFY `type` ENUM('Holiday','School','Event','General') DEFAULT 'General'");
    }
};
