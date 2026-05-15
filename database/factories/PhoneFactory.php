<?php

namespace Database\Factories;

use App\Models\Phone;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Phone>
 */
class PhoneFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $category = \App\Models\Category::inRandomOrder()->first();
        $electronic = \App\Models\Electronic::inRandomOrder()->first();
        return [
            'category_id' => $category->id,
            'electronic_id' => $electronic->id,
            'name' => fake()->randomElement(['iphone 15','Samsung S23','Xiaomi 15']),
            'price' => fake()->numberBetween(2,20000,90000),
            'code' => fake()->bothify('IP-######'),
        ];
    }
}
