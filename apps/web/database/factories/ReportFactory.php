<?php

namespace Database\Factories;

use App\Models\Challenge;
use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Report>
 */
class ReportFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'challenge_id' => Challenge::factory(),
            'body_md' => "# Hesabat\n\nTapıntı və tövsiyə.",
            'score' => null,
            'reviewer_id' => null,
        ];
    }
}
