<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->randomElement(['Koncert', 'Workshop', 'Přednáška', 'Výstava', 'Beseda']).' '.fake()->unique()->numberBetween(1, 99999),
            'location' => fake()->randomElement(['Praha', 'Brno', 'Ostrava', 'Plzeň', 'Olomouc']),
            'starts_at' => now()->addDays(fake()->numberBetween(1, 120))->setTime(18, 0),
            'capacity' => fake()->numberBetween(10, 100),
            'published' => true,
        ];
    }

    public function unpublished(): static
    {
        return $this->state(['published' => false]);
    }

    public function past(): static
    {
        return $this->state(['starts_at' => now()->subWeek()]);
    }
}
