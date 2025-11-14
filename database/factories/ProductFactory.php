<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $productNames = [
            'iPhone 15 Pro Max', 'Laptop ASUS ROG', 'Kemeja Oxford', 
            'Sepatu Nike Air Zoom', 'Jam Tangan Casio', 'Kursi Kayu Jati',
            'Meja Belajar Minimalis', 'Headphone Sony WH-1000XM5', 
            'Lipstik Wardah Matte', 'Dumbbell 10kg'
        ];

        $name = $this->faker->randomElement($productNames);

        return [
            'category_id' => Category::inRandomOrder()->first()->id ?? Category::factory(),
            'title' => $name,
            'slug' => Str::slug($name),
            'description' => $this->faker->paragraph(),
            'price' => $this->faker->numberBetween(100000, 10000000),
            'stock' => $this->faker->numberBetween(10, 100),
        ];
    }
}
