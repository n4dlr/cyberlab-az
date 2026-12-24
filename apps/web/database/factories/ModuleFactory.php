<?php

namespace Database\Factories;

use App\Models\Module;
use App\Models\Track;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Module>
 */
class ModuleFactory extends Factory
{
    public function definition(): array
    {
        $num = fake()->unique()->numberBetween(10, 9999);

        return [
            'track_id' => Track::factory(),
            'code' => 'M'.$num,
            'slug' => 'module-'.$num,
            'title' => 'Modul '.$num,
            'phase' => 1,
            'position' => 1,
        ];
    }
}
