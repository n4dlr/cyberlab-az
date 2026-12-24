<?php

namespace Database\Factories;

use App\Models\Hint;
use App\Models\HintUnlock;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HintUnlock>
 */
class HintUnlockFactory extends Factory
{
    public function definition(): array
    {
        return [
            'hint_id' => Hint::factory(),
            'user_id' => User::factory(),
        ];
    }
}
