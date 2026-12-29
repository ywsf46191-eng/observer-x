<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;



class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Workspace Owner',
            'email' => 'owner@observerx.test',
        ]);

        User::factory()->create([
            'name' => 'Workspace Admin',
            'email' => 'admin@observerx.test',
        ]);

        User::factory()->create([
            'name' => 'Workspace Member',
            'email' => 'member@observerx.test',
        ]);
    }
}
