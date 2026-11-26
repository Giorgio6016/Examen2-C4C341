<?php

namespace Database\Factories;

use App\Models\Tour;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tour>
 */
class TourFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => fake()->randomElement(['Canopy', 'Cabalgata', 'Aguas termales', 'Tubing', 'Caminata al volcán']),
            'precioPorPersona' => fake()->randomFloat(2, 20, 150),
            'duracionHoras' => fake()->numberBetween(1, 8),
        ];
    }
}
