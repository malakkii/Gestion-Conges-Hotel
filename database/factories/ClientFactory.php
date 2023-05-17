<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Client>
 */
class ClientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'client_number' => $this->faker->randomNumber(9, true),
            'name' => $this->faker->name(),
            'phone' => $this->faker->randomNumber(9, true),
            'address' => $this->faker->address(),
            'Email' => $this->faker->unique()->safeEmail(),
        ];
    }
}
