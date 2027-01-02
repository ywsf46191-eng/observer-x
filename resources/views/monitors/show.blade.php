@extends('layouts.app')

@section('title', 'Monitor Details — Observer X')

@section('content')

@php


    // Temporary local demo data
    if (
        app()->environment('local') &&
        !is_object($monitor ?? null)
    ) {

        $demoMonitors = require resource_path(
            'views/monitors/demo-data.php'
        );

        $monitor = $demoMonitors->firstWhere(
            'id',
            (int) request()->route('monitor')
        );

        if ($monitor) {

            $sslDaysRemaining = $monitor->ssl_days_remaining;

            require resource_path(
                'views/monitors/demo-performance.php'
            );
        }
    }

    $monitorData = is_object($monitor ?? null)
        ? $monitor
        : null;

    $monitorId = $monitorData?->id
        ?? request()->route('monitor');

    $status = $monitorData?->status ?? null;

    if (isset($monitorData->is_active) && !$monitorData->is_active) {
        $status = 'paused';
    }


@endphp

<div x-data="{ period: '24h' }" class="space-y-6">

    <!-- Breadcrumb -->
    <div class="flex items-center gap-2 text-sm">

        <a href="{{ route('monitors.index') }}"
           class="text-slate-500 transition hover:text-indigo-600">

            Monitors

        </a>

        <svg class="h-4 w-4 text-slate-400"
             fill="none"
             viewBox="0 0 24 24"
             stroke="currentColor"
             stroke-width="2">

            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M9 5l7 7-7 7"/>

        </svg>

        <span class="font-medium text-indigo-600">
            Monitor Details
        </span>

    </div>

    <!-- Monitor Header -->
    <div class="rounded-2xl border border-slate-200
                bg-white p-6 shadow-sm">

        <div class="flex flex-col gap-6 lg:flex-row
                    lg:items-center lg:justify-between">

            <!-- Monitor Information -->
            <div class="flex min-w-0 items-center gap-4">

                <!-- Website Icon -->
                <div class="flex h-16 w-16 shrink-0 items-center
                            justify-center rounded-2xl
                            bg-indigo-50 text-indigo-600">

                    <svg class="h-8 w-8"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.5">

                        <circle cx="12" cy="12" r="9"/>

                        <path d="M3 12h18
                                 M12 3a15 15 0 010 18
                                 M12 3a15 15 0 000 18"/>

                    </svg>

                </div>

                <!-- Monitor Name and Status -->
                <div class="min-w-0">

                    <div class="flex flex-wrap items-center gap-3">

                        <h1 class="break-words text-xl font-bold
                                   text-slate-900 sm:text-2xl">

                            {{ $monitorData?->name ?? 'Monitor Details' }}

                        </h1>

                        <!-- Status Badge -->
                        @if ($status === 'up')

                            <span class="inline-flex items-center gap-2
                                         rounded-full bg-emerald-50
                                         px-3 py-1 text-xs font-semibold
                                         text-emerald-700">

                                <span class="h-2 w-2 rounded-full
                                             bg-emerald-500">
                                </span>

                                Operational

                            </span>

                        @elseif ($status === 'down')

                            <span class="inline-flex items-center gap-2
                                         rounded-full bg-rose-50
                                         px-3 py-1 text-xs font-semibold
                                         text-rose-600">

                                <span class="h-2 w-2 rounded-full
                                             bg-rose-500">
                                </span>

                                Down

                            </span>

                        @elseif ($status === 'paused')

                            <span class="rounded-full bg-amber-50
                                         px-3 py-1 text-xs font-semibold
                                         text-amber-700">

                                Paused

                            </span>

                        @else

                            <span class="rounded-full bg-slate-100
                                         px-3 py-1 text-xs font-semibold
                                         text-slate-500">

                                {{ $status === 'pending' ? 'Pending' : 'No data' }}

                            </span>

                        @endif

                    </div>

                    <!-- Website URL -->
                    <p class="mt-2 break-all text-sm text-slate-500">

                        {{ $monitorData?->url ?? '—' }}

                    </p>

                </div>

            </div>

            <!-- Monitor Actions -->
            <div class="flex flex-wrap items-center gap-3">

                <!-- Pause / Resume -->
                <button
                    type="button"
                    disabled
                    title="Awaiting backend integration"
                    class="inline-flex h-11 cursor-not-allowed
                           items-center justify-center gap-2
                           rounded-xl border border-slate-200
                           bg-white px-5 text-sm font-medium
                           text-slate-500 opacity-70">

                    <svg class="h-5 w-5"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.8">

                        @if ($status === 'paused')

                            <path stroke-linejoin="round"
                                  d="M8 5l11 7-11 7z"/>

                        @else

                            <path stroke-linecap="round"
                                  d="M8 5v14M16 5v14"/>

                        @endif

                    </svg>

                    {{ $status === 'paused' ? 'Resume' : 'Pause' }}

                </button>

                <!-- Edit Monitor -->
                @if ($monitorId)

                    <a href="{{ route('monitors.edit', $monitorId) }}"
                       class="inline-flex h-11 items-center
                              justify-center gap-2 rounded-xl
                              bg-brand-500 px-5 text-sm
                              font-semibold text-white
                              shadow-md shadow-indigo-500/20
                              transition hover:bg-brand-600">

                        <svg class="h-5 w-5"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="1.8">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M4 16l12-12 4 4-12 12H4v-4z
                                     M14 6l4 4"/>

                        </svg>

                        Edit Monitor

                    </a>

                @endif

            </div>

        </div>

        <!-- Monitor Additional Information -->
        <div class="mt-6 grid grid-cols-1 gap-5
                    border-t border-slate-100 pt-5
                    sm:grid-cols-3">

            <div>

                <p class="text-xs font-medium text-slate-400">
                    Check Interval
                </p>

                <p class="mt-1 text-sm font-semibold text-slate-700">

                    {{ isset($monitorData->interval_sec)
                        ? $monitorData->interval_sec . ' sec'
                        : '—' }}

                </p>

            </div>

            <div>

                <p class="text-xs font-medium text-slate-400">
                    Last Checked
                </p>

                <p class="mt-1 text-sm font-semibold text-slate-700">

                    {{ $monitorData?->last_checked_at ?? '—' }}

                </p>

            </div>

            <div>

                <p class="text-xs font-medium text-slate-400">
                    Keyword Monitoring
                </p>

                <p class="mt-1 break-words text-sm font-semibold
                          text-slate-700">

                    {{ $monitorData?->keyword ?? '—' }}

                </p>

            </div>

        </div>

    </div>

    <!-- Performance Header -->
    <div class="flex flex-col gap-4 sm:flex-row
                sm:items-center sm:justify-between">

        <div>

            <h2 class="text-lg font-bold text-slate-900">
                Performance Overview
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Monitor availability and response time.
            </p>

        </div>

        <!-- Period Filter -->
        <div class="flex w-fit gap-1 rounded-xl border
                    border-slate-200 bg-white p-1 shadow-sm">

            @foreach ([
                '24h' => '24 Hours',
                '7d' => '7 Days',
                '30d' => '30 Days'
            ] as $key => $label)

                <button
                    type="button"
                    @click="period = '{{ $key }}'"
                    :aria-pressed="period === '{{ $key }}'"
                    :class="period === '{{ $key }}'
                        ? 'bg-indigo-50 text-indigo-600'
                        : 'text-slate-500 hover:bg-slate-50'"
                    class="rounded-lg px-4 py-2 text-xs
                           font-semibold transition">

                    {{ $label }}

                </button>

            @endforeach

        </div>

    </div>

    <!-- Performance Cards -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

        <!-- Uptime -->
        <div class="rounded-2xl border border-slate-200
                    bg-white p-5 shadow-sm transition
                    hover:shadow-md">

            <div class="flex items-center justify-between">

                <p class="text-sm font-medium text-slate-500">
                    Uptime
                </p>

                <div class="flex h-10 w-10 items-center
                            justify-center rounded-xl
                            bg-emerald-50 text-emerald-600">

                    <svg class="h-5 w-5"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.8">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M2 12h5l3-8 4 16 3-8h5"/>

                    </svg>

                </div>

            </div>

            <h3 class="mt-3 text-3xl font-bold text-slate-900">

                @foreach (['24h', '7d', '30d'] as $key)

                    <span x-show="period === '{{ $key }}'" x-cloak>

                        {{ isset($uptimeRatio[$key])
                            ? $uptimeRatio[$key] . '%'
                            : '—' }}

                    </span>

                @endforeach

            </h3>

            <p class="mt-3 text-xs text-slate-400"
               x-text="'Availability over the last ' + period">
            </p>

        </div>

        <!-- Average Response Time -->
        <div class="rounded-2xl border border-slate-200
                    bg-white p-5 shadow-sm transition
                    hover:shadow-md">

            <div class="flex items-center justify-between">

                <p class="text-sm font-medium text-slate-500">
                    Avg. Response Time
                </p>

                <div class="flex h-10 w-10 items-center
                            justify-center rounded-xl
                            bg-blue-50 text-blue-600">

                    <svg class="h-5 w-5"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.8">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M13 2L3 14h8l-1 8 11-13h-8z"/>

                    </svg>

                </div>

            </div>

            <h3 class="mt-3 text-3xl font-bold text-slate-900">

                @foreach (['24h', '7d', '30d'] as $key)

                    <span x-show="period === '{{ $key }}'" x-cloak>

                        {{ isset($avgResponseTime[$key])
                            ? $avgResponseTime[$key] . ' ms'
                            : '—' }}

                    </span>

                @endforeach

            </h3>

            <p class="mt-3 text-xs text-slate-400">
                Average server latency
            </p>

        </div>

        <!-- Incidents -->
        <div class="rounded-2xl border border-slate-200
                    bg-white p-5 shadow-sm transition
                    hover:shadow-md">

            <div class="flex items-center justify-between">

                <p class="text-sm font-medium text-slate-500">
                    Incidents
                </p>

                <div class="flex h-10 w-10 items-center
                            justify-center rounded-xl
                            bg-rose-50 text-rose-600">

                    <svg class="h-5 w-5"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.8">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M12 3L2 21h20L12 3z
                                 M12 9v5M12 17h.01"/>

                    </svg>

                </div>

            </div>

            <h3 class="mt-3 text-3xl font-bold text-slate-900">

                @foreach (['24h', '7d', '30d'] as $key)

                    <span x-show="period === '{{ $key }}'" x-cloak>

                        {{ $incidentCount[$key] ?? '—' }}

                    </span>

                @endforeach

            </h3>

            <p class="mt-3 text-xs text-slate-400">
                Recorded outages
            </p>

        </div>

        <!-- SSL Certificate -->
        <div class="rounded-2xl border border-slate-200
                    bg-white p-5 shadow-sm transition
                    hover:shadow-md">

            <div class="flex items-center justify-between">

                <p class="text-sm font-medium text-slate-500">
                    SSL Certificate
                </p>

                <div class="flex h-10 w-10 items-center
                            justify-center rounded-xl
                            bg-amber-50 text-amber-600">

                    <svg class="h-5 w-5"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.8">

                        <rect x="5" y="10"
                              width="14" height="11" rx="2"/>

                        <path d="M8 10V6a4 4 0 018 0v4"/>

                    </svg>

                </div>

            </div>

            <h3 class="mt-3 text-3xl font-bold text-slate-900">

                @if (isset($sslDaysRemaining))

                    @if ($sslDaysRemaining < 0)

                        <span class="text-rose-600">
                            Expired
                        </span>

                    @else

                        {{ $sslDaysRemaining }}

                        <span class="text-base font-medium
                                     text-slate-400">
                            days
                        </span>

                    @endif

                @else

                    —

                @endif

            </h3>

            <p class="mt-3 text-xs text-slate-400">

                @if (isset($sslDaysRemaining) && $sslDaysRemaining < 0)

                    <span class="text-rose-600">
                        Certificate expired
                    </span>

                @elseif (isset($sslDaysRemaining) && $sslDaysRemaining <= 14)

                    <span class="text-amber-600">
                        Expiring soon
                    </span>

                @else

                    Days until expiration

                @endif

            </p>

        </div>

    </div>

    <!-- Charts Section -->
<div class="space-y-6">

    <!-- Response Time Chart -->
    <div class="rounded-2xl border border-slate-200
                bg-white p-6 shadow-sm">

        <!-- Header -->
        <div class="flex flex-wrap items-center
                    justify-between gap-4">

            <div class="flex items-center gap-3">

                <div class="flex h-11 w-11 items-center
                            justify-center rounded-xl
                            bg-indigo-50 text-indigo-600">

                    <svg class="h-6 w-6"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.8">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M3 3v18h18 M7 14l4-4
                                 4 4 6-7"/>

                    </svg>

                </div>

                <div>

                    <h3 class="text-base font-semibold text-slate-900">
                        Response Time
                    </h3>

                    <p class="mt-1 text-xs text-slate-500">

                        Average latency over the last

                        <span x-text="period"></span>

                    </p>

                </div>

            </div>

            <!-- Legend -->
            <div class="flex items-center gap-2">

                <span class="h-2.5 w-2.5 rounded-full
                             bg-indigo-500">
                </span>

                <span class="text-xs font-medium text-slate-500">
                    Response Time (ms)
                </span>

            </div>

        </div>

        <!-- Chart -->
        <div
            class="relative mt-6 h-72"
            x-data="responseChart(@js($responseTimeData ?? []))"
            x-effect="renderChart(period)"
        >

            <canvas
                x-ref="canvas"
                x-show="hasData"
                role="img"
                aria-label="Response time chart">
            </canvas>

            <!-- Empty State -->
            <div
                x-show="!hasData"
                x-cloak
                class="absolute inset-0 flex flex-col
                       items-center justify-center rounded-xl
                       border border-dashed border-slate-200
                       bg-slate-50">

                <svg class="mb-4 h-10 w-10 text-indigo-400"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="1.5">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M3 3v18h18 M7 14l4-4 4 4 6-7"/>

                </svg>

                <h4 class="text-sm font-semibold text-slate-700">
                    No response time data
                </h4>

                <p class="mt-1 text-xs text-slate-400">
                    No measurements available for this period.
                </p>

            </div>

        </div>

    </div>

    <!-- 30-Day Uptime Chart -->
    <div class="rounded-2xl border border-slate-200
                bg-white p-6 shadow-sm">

        <!-- Header -->
        <div class="flex flex-wrap items-center
                    justify-between gap-4">

            <div class="flex items-center gap-3">

                <div class="flex h-11 w-11 items-center
                            justify-center rounded-xl
                            bg-emerald-50 text-emerald-600">

                    <svg class="h-6 w-6"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.8">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M3 3v18h18
                                 M7 16V9
                                 M12 16V5
                                 M17 16v-6"/>

                    </svg>

                </div>

                <div>

                    <h3 class="text-base font-semibold text-slate-900">
                        Uptime History
                    </h3>

                    <p class="mt-1 text-xs text-slate-500">
                        Daily availability over the last 30 days
                    </p>

                </div>

            </div>

            <!-- Uptime Percentage -->
            <div class="rounded-xl bg-emerald-50 px-4 py-2">

                <span class="text-sm font-semibold text-emerald-700">

                    {{ isset($uptimeRatio['30d'])
                        ? $uptimeRatio['30d'] . '%'
                        : '—' }}

                </span>

            </div>

        </div>

        <!-- Chart -->
        <div
            class="relative mt-6 h-64"
            x-data="uptimeChart(@js($dailyUptime ?? []))"
        >

            <canvas
                x-ref="uptimeCanvas"
                x-show="hasData"
                role="img"
                aria-label="30-day uptime chart">
            </canvas>

            <!-- Empty State -->
            <div
                x-show="!hasData"
                x-cloak
                class="absolute inset-0 flex flex-col
                       items-center justify-center rounded-xl
                       border border-dashed border-slate-200
                       bg-slate-50">

                <svg class="mb-4 h-10 w-10 text-emerald-400"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="1.5">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M3 3v18h18 M7 16V9
                             M12 16V5 M17 16v-6"/>

                </svg>

                <h4 class="text-sm font-semibold text-slate-700">
                    No uptime data
                </h4>

                <p class="mt-1 text-xs text-slate-400">
                    Uptime history will appear after monitoring starts.
                </p>

            </div>

        </div>

        <!-- Chart Legend -->
        <div class="mt-6 flex flex-wrap items-center
                    justify-center gap-5 border-t
                    border-slate-100 pt-5">

            <div class="flex items-center gap-2">

                <span class="h-3 w-3 rounded-sm bg-emerald-500">
                </span>

                <span class="text-xs text-slate-500">
                    100% Uptime
                </span>

            </div>

            <div class="flex items-center gap-2">

                <span class="h-3 w-3 rounded-sm bg-amber-500">
                </span>

                <span class="text-xs text-slate-500">
                    95% – &lt;100%
                </span>

            </div>

            <div class="flex items-center gap-2">

                <span class="h-3 w-3 rounded-sm bg-rose-500">
                </span>

                <span class="text-xs text-slate-500">
                    Below 95%
                </span>

            </div>

            <div class="flex items-center gap-2">

                <span class="h-3 w-3 rounded-sm border
                             border-dashed border-slate-400">
                </span>

                <span class="text-xs text-slate-500">
                    No Data
                </span>

            </div>

        </div>

    </div>

</div>

   <!-- Check Logs -->
<div class="overflow-hidden rounded-2xl border
            border-slate-200 bg-white shadow-sm">

    <!-- Header -->
    <div class="flex items-center justify-between
                border-b border-slate-100 px-6 py-5">

        <div class="flex items-center gap-3">

            <div class="flex h-11 w-11 items-center
                        justify-center rounded-xl
                        bg-indigo-50 text-indigo-600">

                <svg class="h-6 w-6"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="1.7">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M9 5h11M9 12h11M9 19h11
                             M4 5h.01M4 12h.01M4 19h.01"/>

                </svg>

            </div>

            <div>

                <h3 class="text-base font-semibold text-slate-900">
                    Check Logs
                </h3>

                <p class="mt-1 text-xs text-slate-500">
                    Latest monitoring checks and response details.
                </p>

            </div>

        </div>

    </div>

    <!-- Table -->
    <div class="overflow-x-auto">

        <table class="w-full min-w-[750px] text-left">

            <thead>

                <tr class="border-b border-slate-100 bg-slate-50">

                    @foreach ([
                        'Checked At',
                        'Status',
                        'HTTP Code',
                        'Response Time',
                        'Error Message'
                    ] as $heading)

                        <th class="px-6 py-4 text-xs
                                   font-semibold text-slate-500">

                            {{ $heading }}

                        </th>

                    @endforeach

                </tr>

            </thead>

            <tbody class="divide-y divide-slate-100">

                @forelse ($checkLogs ?? [] as $log)

                    <tr class="transition hover:bg-slate-50">

                        <!-- Checked At -->
                        <td class="px-6 py-4">

                            <p class="text-sm font-medium text-slate-700">

                                {{ $log->checked_at->format('d M Y') }}

                            </p>

                            <p class="mt-1 text-xs text-slate-400">

                                {{ $log->checked_at->format('H:i:s') }}

                            </p>

                        </td>

                        <!-- Status -->
                        <td class="px-6 py-4">

                            @if ($log->is_up)

                                <span class="inline-flex items-center gap-2
                                             rounded-full bg-emerald-50
                                             px-3 py-1 text-xs
                                             font-semibold text-emerald-700">

                                    <span class="h-2 w-2 rounded-full
                                                 bg-emerald-500">
                                    </span>

                                    Up

                                </span>

                            @else

                                <span class="inline-flex items-center gap-2
                                             rounded-full bg-rose-50
                                             px-3 py-1 text-xs
                                             font-semibold text-rose-600">

                                    <span class="h-2 w-2 rounded-full
                                                 bg-rose-500">
                                    </span>

                                    Down

                                </span>

                            @endif

                        </td>

                        <!-- HTTP Code -->
                        <td class="px-6 py-4">

                            <span @class([
                                'rounded-lg px-3 py-1 font-mono text-xs font-semibold',
                                'bg-emerald-50 text-emerald-700' => $log->is_up,
                                'bg-rose-50 text-rose-600' => !$log->is_up,
                            ])>

                                {{ $log->status_code ?? '—' }}

                            </span>

                        </td>

                        <!-- Response Time -->
                        <td class="px-6 py-4">

                            <span class="text-sm font-medium text-slate-700">

                                {{ isset($log->response_time_ms)
                                    ? $log->response_time_ms . ' ms'
                                    : '—' }}

                            </span>

                        </td>

                        <!-- Error Message -->
                        <td class="px-6 py-4">

                            <span @class([
                                'text-sm',
                                'text-rose-600' => $log->error_message,
                                'text-slate-400' => !$log->error_message,
                            ])>

                                {{ $log->error_message ?? '—' }}

                            </span>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="5"
                            class="px-6 py-14 text-center">

                            <h4 class="text-sm font-semibold text-slate-700">
                                No check logs available
                            </h4>

                            <p class="mt-2 text-xs text-slate-400">
                                Monitoring results will appear here.
                            </p>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

    <!-- Recent Incidents -->
<div class="overflow-hidden rounded-2xl border
            border-slate-200 bg-white shadow-sm">

    <!-- Header -->
    <div class="flex items-center justify-between
                border-b border-slate-100 px-6 py-5">

        <div class="flex items-center gap-3">

            <div class="flex h-11 w-11 items-center
                        justify-center rounded-xl
                        bg-rose-50 text-rose-600">

                <svg class="h-6 w-6"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="1.7">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M12 3L2 21h20L12 3z
                             M12 9v5M12 17h.01"/>

                </svg>

            </div>

            <div>

                <h3 class="text-base font-semibold text-slate-900">
                    Recent Incidents
                </h3>

                <p class="mt-1 text-xs text-slate-500">
                    Recent outages and recovery history.
                </p>

            </div>

        </div>

        <a href="{{ route('incidents.index') }}"
           class="text-sm font-semibold text-indigo-600
                  hover:text-indigo-800">

            View All →

        </a>

    </div>

    <!-- Table -->
    <div class="overflow-x-auto">

        <table class="w-full min-w-[850px] text-left">

            <thead>

                <tr class="border-b border-slate-100 bg-slate-50">

                    @foreach ([
                        'Cause',
                        'Status',
                        'Started At',
                        'Resolved At',
                        'Duration',
                        'Details'
                    ] as $heading)

                        <th class="px-6 py-4 text-xs
                                   font-semibold text-slate-500">

                            {{ $heading }}

                        </th>

                    @endforeach

                </tr>

            </thead>

            <tbody class="divide-y divide-slate-100">

                @forelse ($recentIncidents ?? [] as $incident)

                    <tr class="transition hover:bg-slate-50">

                        <!-- Cause -->
                        <td class="px-6 py-4">

                            <p class="text-sm font-medium text-slate-800">

                                {{ $incident->cause ?? '—' }}

                            </p>

                        </td>

                        <!-- Status -->
                        <td class="px-6 py-4">

                            @if ($incident->resolved_at)

                                <span class="rounded-full bg-emerald-50
                                             px-3 py-1 text-xs
                                             font-semibold text-emerald-700">

                                    ● Resolved

                                </span>

                            @else

                                <span class="rounded-full bg-rose-50
                                             px-3 py-1 text-xs
                                             font-semibold text-rose-600">

                                    ● Ongoing

                                </span>

                            @endif

                        </td>

                        <!-- Started At -->
                        <td class="px-6 py-4 text-sm text-slate-600">

                            {{ $incident->started_at->format('d M Y, H:i') }}

                        </td>

                        <!-- Resolved At -->
                        <td class="px-6 py-4 text-sm text-slate-600">

                            {{ $incident->resolved_at?->format('d M Y, H:i') ?? '—' }}

                        </td>

                        <!-- Duration -->
                        <td class="px-6 py-4">

                            @if (isset($incident->duration_sec))

                                <span class="text-sm font-medium
                                             text-slate-700">

                                    {{ intdiv($incident->duration_sec, 60) }}m
                                    {{ $incident->duration_sec % 60 }}s

                                </span>

                            @else

                                <span class="text-sm font-medium
                                             text-rose-600">

                                    Ongoing

                                </span>

                            @endif

                        </td>

                        <!-- View Incident -->
                        <td class="px-6 py-4">

                            <a href="{{ route('incidents.show', $incident->id) }}"
                               class="inline-flex items-center gap-1
                                      text-sm font-semibold
                                      text-indigo-600
                                      hover:text-indigo-800">

                                View →

                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6"
                            class="px-6 py-14 text-center">

                            <div class="mx-auto mb-4 flex h-14 w-14
                                        items-center justify-center
                                        rounded-full bg-emerald-50
                                        text-emerald-600">

                                <svg class="h-7 w-7"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="1.8">

                                    <circle cx="12" cy="12" r="9"/>

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M8 12l3 3 5-6"/>

                                </svg>

                            </div>

                            <h4 class="text-sm font-semibold text-slate-700">
                                No recent incidents
                            </h4>

                            <p class="mt-2 text-xs text-slate-400">
                                No recorded outages for this monitor.
                            </p>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

</div>

@endsection