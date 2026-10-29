<?php

namespace Database\Factories;

use App\Models\Period;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Period>
 */
class PeriodFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startYear = fake()->numberBetween(2023, 2030);

        return [
            'name' => "{$startYear}/".($startYear + 1),
            'start_year' => $startYear,
            'end_year' => $startYear + 1,
            'is_active' => true,
        ];
    }
}
