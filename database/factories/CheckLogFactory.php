<?php

namespace Database\Factories;

use App\Models\CheckLog;
use App\Models\Monitor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CheckLog>
 */
class CheckLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'monitor_id' => Monitor::factory(),
            'status_code' => 200,
            'response_time_ms' => fake()->numberBetween(80, 600),
            'is_up' => true,
            'checked_at' => now(),
        ];
    }
}
