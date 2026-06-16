<?php

namespace Database\Seeders;

use App\Models\ProductType;
use Illuminate\Database\Seeder;

class ProductTypeSeeder extends Seeder
{
    public function run(): void
    {
        $productTypes = [
            ['name' => 'Hat', 'type' => 'General', 'is_active' => true],
            ['name' => 'Hoodie', 'type' => 'General', 'is_active' => true],
            ['name' => 'Sweatshirt', 'type' => 'General', 'is_active' => true],
            ['name' => 'T-Shirt', 'type' => 'General', 'is_active' => true],
            ['name' => 'Polo', 'type' => 'General', 'is_active' => true],
            ['name' => 'Other', 'type' => 'General', 'is_active' => true],
        ];

        foreach ($productTypes as $productType) {
            ProductType::create($productType);
        }
    }
}
