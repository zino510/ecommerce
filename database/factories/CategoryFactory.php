<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    public function definition(): array
    {
        $categories = ['Elektronik', 'Fashion', 'Kecantikan', 'Perabotan', 'Olahraga'];

        return [
            'name' => $this->faker->unique()->randomElement($categories),
            'slug' => fn(array $attr) => \Str::slug($attr['name']),
        ];
    }
}
