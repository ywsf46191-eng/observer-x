<?php

namespace Database\Seeders;

use App\Models\Incident;
use App\Models\Monitor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class IncidentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $website = Monitor::where('name', 'Main Website')->first();
        $api = Monitor::where('name', 'API Server')->first();
        $store = Monitor::where('name', 'Online Store')->first();

        Incident::factory()->create([
            'monitor_id' => $website->id,
            'started_at' => now()->subHours(200),
            'resolved_at' => now()->subHours(198),
            'duration_sec' => 2 * 3600,
        ]);

        Incident::factory()->create([
            'monitor_id' => $api->id,
            'started_at' => now()->subHours(500),
            'resolved_at' => now()->subHours(497),
            'duration_sec' => 3 * 3600,
        ]);

        Incident::factory()->create([
            'monitor_id' => $store->id,
            'started_at' => now()->subHours(2),
            'resolved_at' => null,
            'duration_sec' => null,
        ]);
    }
}
