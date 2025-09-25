<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Car>
 */
class CarFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'car_make' => fake()->company(),
            'car_model' => fake()->word(),
            'car_year' => fake()->year(),
            'car_price' => fake()->randomFloat(2, 1000, 100000),
            'car_status' => fake()->boolean(),
        ];
    }
}
