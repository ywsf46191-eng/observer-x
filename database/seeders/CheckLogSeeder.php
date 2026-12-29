<?php

namespace Database\Seeders;

use App\Models\CheckLog;
use App\Models\Monitor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CheckLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
            $outages = [
                    'Main Website' => [200, 199],
                    'API Server' => [500, 499, 498],
                    'Online Store' => [2, 1, 0],
        ];

        foreach ($outages as $name => $downHours) {
            $monitor = Monitor::where('name', $name)->first();
            $rows = [];

            for ($hour = 719; $hour >= 0; $hour--) {
                $isUp = ! in_array($hour, $downHours);

                $rows[] = [
                    'monitor_id' => $monitor->id,
                    'status_code' => $isUp ? 200 : null,
                    'response_time_ms' => $isUp ? fake()->numberBetween(80, 600) : null,
                    'is_up' => $isUp,
                    'error_message' => $isUp ? null : 'Connection timed out',
                    'checked_at' => now()->subHours($hour),
                ];
            }

            CheckLog::insert($rows);
        }
    }
}
