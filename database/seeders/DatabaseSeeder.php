<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Category::factory(50)->create()->each(function ($category) {
            Product::factory(3)->create([
                'category_id' => $category->id
            ]);
        });

        // Only seed categories & products without images
        // Category::factory(50)->hasProducts(3)->create();
    }
}
