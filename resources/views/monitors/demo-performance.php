<?php

$baseLatency = $monitor->response_time_ms ?? 180;

$monitorId = (int) $monitor->id;

$now = now();

$responseTimeData = [];

$avgResponseTime = [];

$uptimeRatio = [];

$incidentCount = [];

$dailyUptime = [];

// Response time demo data
$periods = [
    '24h' => 24,
    '7d' => 7,
    '30d' => 30,
];

foreach ($periods as $period => $count) {

    $labels = [];
    $values = [];

    for ($i = $count - 1; $i >= 0; $i--) {

        $date = $period === '24h'
            ? $now->copy()->subHours($i)
            : $now->copy()->subDays($i);

        $labels[] = $period === '24h'
            ? $date->format('H:i')
            : $date->format('d M');

        $variation = round(
            sin(($i + $monitorId) * 1.4) * 24
        );

        $latency = max(
            30,
            $baseLatency + $variation + (($i * 13) % 19)
        );

        // Simulate missing measurements
        if (
            ($monitor->status === 'down' && $i === 0) ||
            (!$monitor->is_active && $period === '24h' && $i < 3)
        ) {
            $latency = null;
        }

        $values[] = $latency;
    }

    $responseTimeData[$period] = [
        'labels' => $labels,
        'values' => $values,
    ];

    $validValues = array_filter(
        $values,
        fn ($value) => $value !== null
    );

    $avgResponseTime[$period] = count($validValues)
        ? round(array_sum($validValues) / count($validValues))
        : null;
}

// Daily uptime demo data
for ($i = 29; $i >= 0; $i--) {

    $date = $now->copy()
        ->subDays($i)
        ->format('Y-m-d');

    $uptime = 100;

    if ($monitor->status === 'down' && $i === 0) {
        $uptime = 65.6;
    }

    if ($monitorId === 3 && $i === 8) {
        $uptime = 96;
    }

    if ($monitorId === 2 && $i === 4) {
        $uptime = 98.5;
    }

    if ($monitorId === 1 && $i === 12) {
        $uptime = 99.7;
    }

    if ($monitorId === 4 && $i === 9) {
        $uptime = 96.7;
    }

    if ($monitorId === 6 && $i === 6) {
        $uptime = 86;
    }

    // Days without checks
    if ($monitorId === 6 && in_array($i, [10, 11])) {
        $uptime = null;
    }

    $dailyUptime[$date] = $uptime;
}

// Calculate uptime and incident demo values
foreach (['24h' => 1, '7d' => 7, '30d' => 30] as $period => $days) {

    $periodValues = array_slice($dailyUptime, -$days);

    $validDays = array_filter(
        $periodValues,
        fn ($value) => $value !== null
    );

    $uptimeRatio[$period] = count($validDays)
        ? round(array_sum($validDays) / count($validDays), 2)
        : null;

    // Each affected day represents one simulated incident
    $incidentCount[$period] = count(
        array_filter($validDays, fn ($value) => $value < 100)
    );
}
// Demo Check Logs
$checkLogs = collect();

for ($i = 0; $i < 8; $i++) {

    $isDown = $monitor->status === 'down' && $i < 3;

    $checkLogs->push((object) [
        'status_code' => $isDown ? 503 : 200,

        'response_time_ms' => $isDown
            ? null
            : max(30, $baseLatency + round(sin($i) * 20)),

        'is_up' => !$isDown,

        'error_message' => $isDown
            ? 'Service Unavailable'
            : null,

        'checked_at' => $monitor->last_checked_at
            ->copy()
            ->subSeconds($i * $monitor->interval_sec),
    ]);
}

// Demo Recent Incidents
$recentIncidents = collect();

if ($monitor->status === 'down') {

    $recentIncidents->push((object) [
        'id' => 1,
        'cause' => 'HTTP 503 - Service Unavailable',
        'started_at' => $monitor->last_checked_at
            ->copy()
            ->subSeconds(2 * $monitor->interval_sec),
        'resolved_at' => null,
        'duration_sec' => null,
    ]);
}

$demoIncidentDays = [
    1 => 12,
    2 => 4,
    3 => 8,
    4 => 9,
    6 => 6,
];

if (isset($demoIncidentDays[$monitorId])) {

    $daysAgo = $demoIncidentDays[$monitorId];

    $startedAt = now()
        ->subDays($daysAgo)
        ->setTime(10, 30);

    $duration = (int) round(
        (100 - $dailyUptime[$startedAt->format('Y-m-d')])
        * 864
    );

    $recentIncidents->push((object) [
        'id' => 100 + $monitorId,
        'cause' => 'Connection Timeout',
        'started_at' => $startedAt,
        'resolved_at' => $startedAt->copy()->addSeconds($duration),
        'duration_sec' => $duration,
    ]);
}