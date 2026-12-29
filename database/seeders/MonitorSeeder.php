<?php

namespace Database\Seeders;

use App\Models\Monitor;
use App\Models\Workspace;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MonitorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $workspace = Workspace::where('slug', 'observer-team')->first();

        Monitor::factory()->create([
            'workspace_id' => $workspace->id,
            'name' => 'Main Website',
            'url' => 'https://example.com',
            'keyword' => 'Example',
            'status' => 'up',
            'ssl_expires_at' => now()->addDays(60),
            'last_checked_at' => now(),
        ]);

        Monitor::factory()->create([
            'workspace_id' => $workspace->id,
            'name' => 'API Server',
            'url' => 'https://api.example.com',
            'status' => 'up',
            'ssl_expires_at' => now()->addDays(10),
            'last_checked_at' => now(),
        ]);

        Monitor::factory()->create([
            'workspace_id' => $workspace->id,
            'name' => 'Online Store',
            'url' => 'https://store.example.com',
            'status' => 'down',
            'ssl_expires_at' => now()->addDays(90),
            'last_checked_at' => now(),
        ]);

        Monitor::factory()->create([
            'workspace_id' => $workspace->id,
            'name' => 'New Blog',
            'url' => 'https://blog.example.com',
        ]);
    }
}