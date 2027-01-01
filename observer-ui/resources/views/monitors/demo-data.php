<?php

return collect([

    (object) [
        'id' => 1,
        'name' => 'Main Website',
        'url' => 'https://example.com',
        'status' => 'up',
        'is_active' => true,
        'response_time_ms' => 128,
        'uptime_30d' => 99.99,
        'interval_sec' => 60,
        'keyword' => 'Example Domain',
        'ssl_days_remaining' => 86,
        'last_checked_at' => now()->subSeconds(25),
    ],

    (object) [
        'id' => 2,
        'name' => 'Payment API',
        'url' => 'https://payments.example.com',
        'status' => 'up',
        'is_active' => true,
        'response_time_ms' => 164,
        'uptime_30d' => 99.95,
        'interval_sec' => 300,
        'keyword' => null,
        'ssl_days_remaining' => 142,
        'last_checked_at' => now()->subMinutes(2),
    ],

    (object) [
        'id' => 3,
        'name' => 'App Server',
        'url' => 'https://app.example.com',
        'status' => 'down',
        'is_active' => true,
        'response_time_ms' => null,
        'uptime_30d' => 98.72,
        'interval_sec' => 60,
        'keyword' => null,
        'ssl_days_remaining' => 210,
        'last_checked_at' => now()->subSeconds(40),
    ],

    (object) [
        'id' => 4,
        'name' => 'Corporate Blog',
        'url' => 'https://blog.example.com',
        'status' => 'up',
        'is_active' => true,
        'response_time_ms' => 215,
        'uptime_30d' => 99.89,
        'interval_sec' => 600,
        'keyword' => 'Blog',
        'ssl_days_remaining' => 9,
        'last_checked_at' => now()->subMinutes(4),
    ],

    (object) [
        'id' => 5,
        'name' => 'Authentication API',
        'url' => 'https://auth.example.com',
        'status' => 'up',
        'is_active' => true,
        'response_time_ms' => 95,
        'uptime_30d' => 100,
        'interval_sec' => 60,
        'keyword' => null,
        'ssl_days_remaining' => 180,
        'last_checked_at' => now()->subSeconds(15),
    ],

    (object) [
        'id' => 6,
        'name' => 'Development Server',
        'url' => 'https://dev.example.com',
        'status' => 'up',
        'is_active' => false,
        'response_time_ms' => null,
        'uptime_30d' => 99.50,
        'interval_sec' => 900,
        'keyword' => null,
        'ssl_days_remaining' => 45,
        'last_checked_at' => now()->subHours(3),
    ],

]);