<?php

namespace Database\Factories;

use App\Models\AlertChannel;
use App\Models\Workspace;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AlertChannel>
 */
class AlertChannelFactory extends Factory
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
            'type' => 'email',
            'target' => fake()->safeEmail(),
            'cooldown_min' => 10,
            'is_active' => true,
        ];
    }
}
