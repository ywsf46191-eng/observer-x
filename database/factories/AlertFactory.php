<?php

namespace Database\Factories;

use App\Models\AlertChannel;
use App\Models\Alert;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Alert>
 */
class AlertFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'alert_channel_id' => AlertChannel::factory(),
            'type' => 'test',
            'status' => 'sent',
            'message' => 'Test notification',
            'sent_at' => now(),
        ];
    }
}
