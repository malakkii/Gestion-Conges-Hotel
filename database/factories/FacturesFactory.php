<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Factures>
 */
class FacturesFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'bill_number' => $this->faker->randomNumber(9, true),
            'sum' =>$this->faker->randomNumber(9, true),
            'client' => $this->faker->name(),
            'achat' => $this->faker->name(),
            'date1' => $this->faker->date(),
            'date2' => $this->faker->date(),
        ];
    }
}
