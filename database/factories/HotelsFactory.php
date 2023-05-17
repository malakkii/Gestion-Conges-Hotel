<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Hotels>
 */
class HotelsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
        
            'name' =>$this->faker->name(),
            'ville' => $this->faker->city(),
            'nbretoile' => $this->faker->randomNumber(2, true),
            'address' => $this->faker->address(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->randomNumber(9, true),
            'img' => $this->faker->TINYBLOB(),
        ];
    }
}
