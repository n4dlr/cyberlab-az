<?php

namespace Database\Factories;

use App\Models\GlossaryTerm;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GlossaryTerm>
 */
class GlossaryTermFactory extends Factory
{
    public function definition(): array
    {
        return [
            'term' => fake()->unique()->word().'-'.fake()->unique()->numberBetween(1, 9999),
            'translation' => 'Texniki termin',
            'definition' => fake()->sentence(),
        ];
    }
}
