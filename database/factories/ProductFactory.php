<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $dir = storage_path('app/public/products');

        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        try {
            $image = $this->faker->image($dir, 600, 600, null, false);
            $imagePath = 'products/' . $image;
        } catch (\Exception $e) {
            $imagePath = 'products/default.jpg'; 
        }

        return [
            'product_id' => Product::factory(),
            'image_path' => $imagePath,
        ];
    }
}
