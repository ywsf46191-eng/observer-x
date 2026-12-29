<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Workspace;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class WorkspaceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $owner = User::where('email', 'owner@observerx.test')->first();
        $admin = User::where('email', 'admin@observerx.test')->first();
        $member = User::where('email', 'member@observerx.test')->first();

        $workspace = Workspace::factory()->create([
            'owner_id' => $owner->id,
            'name' => 'Observer Team',
            'slug' => 'observer-team',
        ]);

        $workspace->members()->attach($admin->id, ['role' => 'admin']);
        $workspace->members()->attach($member->id, ['role' => 'member']);
    }
}
