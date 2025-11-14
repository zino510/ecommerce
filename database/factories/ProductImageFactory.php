<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductImageFactory extends Factory
{
    public function definition(): array
    {
        $images = [
            'https://source.unsplash.com/random/800x800?product',
            'https://source.unsplash.com/random/800x800?electronics',
            'https://source.unsplash.com/random/800x800?fashion',
            'https://source.unsplash.com/random/800x800?furniture',
        ];

        return [
            'product_id' => Product::inRandomOrder()->first()->id ?? Product::factory(),
            'image_url' => $this->faker->randomElement($images),
        ];
    }
}
