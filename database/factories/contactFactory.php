<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class contactFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
      
            'Name' => $this->faker->name(),
            'Phone' => $this->faker->randomNumber(9, true),
            'Message' => $this->faker->name(),
            'Email' => $this->faker->unique()->safeEmail(),
        ];
    }
}
