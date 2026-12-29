<?php

namespace Database\Factories;

use App\Models\Workspace;
use App\Models\Monitor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Monitor>
 */
class MonitorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'workspace_id' => Workspace::factory(),
            'name' => fake()->company(),
            'url' => fake()->url(),
            'interval_sec' => 60,
            'status' => 'pending',
            'is_active' => true,
        ];
    }
}
