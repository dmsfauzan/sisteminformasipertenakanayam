<?php

namespace Database\Factories;

use App\Models\Flock;
use Illuminate\Database\Eloquent\Factories\Factory;

class FlockFactory extends Factory
{
    protected $model = Flock::class;

    public function definition(): array
    {
        return [
            'code' => 'FL-'.fake()->unique()->numerify('####'),
            'name' => 'Kelompok '.fake()->word(),
            'chicken_type' => fake()->randomElement(['Broiler', 'Layer', 'Ayam Kampung']),
            'quantity' => fake()->numberBetween(50, 1000),
            'started_at' => fake()->dateTimeBetween('-60 days', 'now'),
            'coop' => 'Kandang '.fake()->randomLetter(),
            'status' => 'aktif',
        ];
    }
}
