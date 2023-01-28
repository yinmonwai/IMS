<?php

namespace Database\Factories;

use App\Models\Township;
use Illuminate\Database\Eloquent\Factories\Factory;

class SubtownshipFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'subtownship_name' => $this->faker->city(),
            'subtownship_name_mm' => $this->faker->city(),
            'township_id' => Township::all()->random()->id,
        ];
    }
}
