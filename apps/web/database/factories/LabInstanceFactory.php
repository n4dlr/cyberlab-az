<?php

namespace Database\Factories;

use App\Models\Lab;
use App\Models\LabInstance;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<LabInstance>
 */
class LabInstanceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'lab_id' => Lab::factory(),
            'user_id' => User::factory(),
            'status' => 'running',
            'container_ref' => 'ctr_'.Str::random(12),
            'network_ref' => 'net_'.Str::random(12),
            'started_at' => now(),
            'expires_at' => now()->addMinutes(60),
        ];
    }
}
