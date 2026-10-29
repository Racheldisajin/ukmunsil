<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Ukm;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Ukm>
 */
class UkmFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->company().' '.fake()->word();

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'category_id' => Category::factory(),
            'status' => Ukm::STATUS_DRAFT,
            'short_description' => fake()->sentence(),
            'description' => fake()->paragraph(),
        ];
    }
}
