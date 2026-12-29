<?php

namespace Database\Seeders;

use App\Models\Alert;
use App\Models\AlertChannel;
use App\Models\Monitor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AlertSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $telegram = AlertChannel::where('type', 'telegram')->first();
        $email = AlertChannel::where('type', 'email')->first();
        $website = Monitor::where('name', 'Main Website')->first();
        $api = Monitor::where('name', 'API Server')->first();
        $store = Monitor::where('name', 'Online Store')->first();

        Alert::factory()->create([
            'alert_channel_id' => $telegram->id,
            'monitor_id' => $website->id,
            'incident_id' => $website->incidents()->first()->id,
            'type' => 'down',
            'message' => 'Main Website is down',
            'sent_at' => now()->subHours(200),
        ]);

        Alert::factory()->create([
            'alert_channel_id' => $telegram->id,
            'monitor_id' => $website->id,
            'incident_id' => $website->incidents()->first()->id,
            'type' => 'recovery',
            'message' => 'Main Website is back up',
            'sent_at' => now()->subHours(198),
        ]);

        Alert::factory()->create([
            'alert_channel_id' => $email->id,
            'monitor_id' => $store->id,
            'incident_id' => $store->incidents()->first()->id,
            'type' => 'down',
            'status' => 'failed',
            'message' => 'Online Store is down',
            'sent_at' => now()->subHours(2),
        ]);

        Alert::factory()->create([
            'alert_channel_id' => $telegram->id,
            'monitor_id' => $api->id,
            'type' => 'ssl',
            'message' => 'API Server SSL certificate expires in 10 days',
        ]);

        Alert::factory()->create([
            'alert_channel_id' => $telegram->id,
        ]);
    }
}
