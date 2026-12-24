<?php

namespace Database\Factories;

use App\Models\LabEvent;
use App\Models\LabInstance;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LabEvent>
 */
class LabEventFactory extends Factory
{
    public function definition(): array
    {
        return [
            'lab_instance_id' => LabInstance::factory(),
            'type' => 'started',
            'payload' => ['source' => 'orchestrator'],
        ];
    }
}
