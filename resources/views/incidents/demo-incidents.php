<?php

$demoMonitors = require resource_path(
    'views/monitors/demo-data.php'
);

return $demoMonitors->flatMap(function ($monitor) {

    $monitorId = (int) $monitor->id;

    require resource_path(
        'views/monitors/demo-performance.php'
    );

    return $recentIncidents->map(function ($incident) use ($monitor) {

        $incident->monitor_id = $monitor->id;

        $incident->monitor_name = $monitor->name;

        $incident->monitor_url = $monitor->url;

        $incident->status = $incident->resolved_at
            ? 'resolved'
            : 'ongoing';

        return $incident;
    });

})->sortByDesc('started_at')->values();