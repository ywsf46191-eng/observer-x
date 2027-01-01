<?php

return collect([

    (object) [
        'id' => 1,
        'name' => 'Primary Email',
        'type' => 'email',
        'target' => 'admin@example.com',
        'cooldown_min' => 5,
        'is_active' => true,
        'created_at' => now()->subDays(20),
    ],

    (object) [
        'id' => 2,
        'name' => 'Team Telegram',
        'type' => 'telegram',
        'target' => '@observer_demo_team',
        'cooldown_min' => 10,
        'is_active' => true,
        'created_at' => now()->subDays(15),
    ],

    (object) [
        'id' => 3,
        'name' => 'Development Webhook',
        'type' => 'webhook',
        'target' => 'https://example.com/webhook',
        'cooldown_min' => 15,
        'is_active' => false,
        'created_at' => now()->subDays(10),
    ],

    (object) [
        'id' => 4,
        'name' => 'Support Email',
        'type' => 'email',
        'target' => 'support@example.com',
        'cooldown_min' => 5,
        'is_active' => true,
        'created_at' => now()->subDays(5),
    ],

]);