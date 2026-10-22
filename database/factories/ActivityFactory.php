<?php

namespace Database\Factories;

use App\Models\Activity;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Activity>
 */
class ActivityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'slug' => fake()->slug(),
            'description' => fake()->paragraph(),
            'location' => fake()->randomElement(['Auditorium Rektorat', 'Gedung Olahraga', 'Lapangan Utama', 'Ruang Seminar FKIP', 'Online via Zoom']),
            'event_date' => fake()->dateTimeBetween('now', '+3 months'),
            'status' => fake()->randomElement(['upcoming', 'ongoing', 'completed']),
            'is_paid' => false,
            'ticket_price' => 0,
            'ticket_url' => null,
            'image' => null,
        ];
    }

    /**
     * Indicate that the event is paid.
     */
    public function paid(int $price = 35000): static
    {
        return $this->state(fn (array $attributes) => [
            'is_paid' => true,
            'ticket_price' => $price,
            'ticket_url' => null,
        ]);
    }

    /**
     * Indicate that the event is free.
     */
    public function free(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_paid' => false,
            'ticket_price' => 0,
            'ticket_url' => null,
        ]);
    }
}
