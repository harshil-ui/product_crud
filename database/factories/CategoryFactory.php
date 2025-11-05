<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CategoryFactory extends Factory
{
    public function definition(): array
    {
        $dir = storage_path('app/public/categories');

        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        $name = $this->faker->unique()->words(2, true);

        $image = null;

        try {
            $image = $this->faker->image($dir, 300, 300, null, false);
        } catch (\Exception $e) {
            $image = "default.png"; 
        }
        return [
            'name'  => ucfirst($name),
            'slug'  => Str::slug($name) . '-' . Str::random(5),
            'image' =>  "categories/{$image}",
        ];
    }
}
