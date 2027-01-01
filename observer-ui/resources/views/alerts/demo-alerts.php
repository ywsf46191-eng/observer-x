<?php

return collect([

    (object) [
        'id' => 1,
        'monitor_id' => 3,
        'monitor_name' => 'App Server',
        'channel' => 'Telegram',
        'type' => 'down',
        'status' => 'sent',
        'message' => 'App Server is down. HTTP 503 Service Unavailable.',
        'sent_at' => now()->subMinutes(2),
    ],

    (object) [
        'id' => 2,
        'monitor_id' => 4,
        'monitor_name' => 'Corporate Blog',
        'channel' => 'Email',
        'type' => 'ssl',
        'status' => 'sent',
        'message' => 'SSL certificate expires in 9 days.',
        'sent_at' => now()->subMinutes(15),
    ],

    (object) [
        'id' => 3,
        'monitor_id' => 2,
        'monitor_name' => 'Payment API',
        'channel' => 'Email',
        'type' => 'recovery',
        'status' => 'sent',
        'message' => 'Payment API is back online.',
        'sent_at' => now()->subDays(4)->setTime(10, 51),
    ],

    (object) [
        'id' => 4,
        'monitor_id' => null,
        'monitor_name' => null,
        'channel' => 'Webhook',
        'type' => 'test',
        'status' => 'failed',
        'message' => 'Test notification failed. Endpoint unavailable.',
        'sent_at' => now()->subHours(3),
    ],

    (object) [
        'id' => 5,
        'monitor_id' => null,
        'monitor_name' => null,
        'channel' => 'Telegram',
        'type' => 'test',
        'status' => 'sent',
        'message' => 'Test notification delivered successfully.',
        'sent_at' => now()->subHours(5),
    ],

    (object) [
        'id' => 6,
        'monitor_id' => 2,
        'monitor_name' => 'Payment API',
        'channel' => 'Telegram',
        'type' => 'down',
        'status' => 'sent',
        'message' => 'Payment API connection timeout detected.',
        'sent_at' => now()->subDays(4)->setTime(10, 30),
    ],

    (object) [
        'id' => 7,
        'monitor_id' => 1,
        'monitor_name' => 'Main Website',
        'channel' => 'Email',
        'type' => 'recovery',
        'status' => 'sent',
        'message' => 'Main Website recovered successfully.',
        'sent_at' => now()->subDays(12)->setTime(10, 34),
    ],

    (object) [
        'id' => 8,
        'monitor_id' => 3,
        'monitor_name' => 'App Server',
        'channel' => 'Email',
        'type' => 'down',
        'status' => 'failed',
        'message' => 'Failed to deliver the outage notification.',
        'sent_at' => now()->subMinute(),
    ],

])->sortByDesc('sent_at')->values();