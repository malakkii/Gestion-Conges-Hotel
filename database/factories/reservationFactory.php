<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\reservation>
 */
class reservationFactory extends Factory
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
            'villeH' => $this->faker->city(),
            'hotel' =>$this->faker->name(),
            'numagent' => $this->faker->randomNumber(2, true),
            'address' => $this->faker->address(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->randomNumber(9, true),
            'date1' =>$this->faker->date(),
            'date2' =>$this->faker->date(),
            'nbrperso' => $this->faker->randomNumber(2, true),
        ];
    }
}
