<?php

namespace Database\Seeders;

use App\Models\AlertChannel;
use App\Models\Workspace;
use Illuminate\Database\Seeder;

class AlertChannelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $workspace = Workspace::where('slug', 'observer-team')->first();

        AlertChannel::factory()->create([
            'workspace_id' => $workspace->id,
            'type' => 'telegram',
            'target' => '123456789',
        ]);

        AlertChannel::factory()->create([
            'workspace_id' => $workspace->id,
            'type' => 'email',
            'target' => 'alerts@observerx.test',
        ]);

        AlertChannel::factory()->create([
            'workspace_id' => $workspace->id,
            'type' => 'webhook',
            'target' => 'https://example.com/webhook',
            'is_active' => false,
        ]);
    }
}
