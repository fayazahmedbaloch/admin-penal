<?php

namespace Database\Seeders;

use App\Models\DesignCategory;
use Illuminate\Database\Seeder;

class DesignCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Holiday', 'type' => 'Holiday', 'is_active' => true],
            ['name' => 'School', 'type' => 'School', 'is_active' => true],
            ['name' => 'Event', 'type' => 'Event', 'is_active' => true],
            ['name' => 'General', 'type' => 'General', 'is_active' => true],
            ['name' => 'Birthday', 'type' => 'Event', 'is_active' => true],
            ['name' => 'Graduation', 'type' => 'School', 'is_active' => true],
        ];

        foreach ($categories as $category) {
            DesignCategory::create($category);
        }
    }
}
