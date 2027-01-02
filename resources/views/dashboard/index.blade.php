@extends('layouts.app')

@section('title', 'Dashboard — Observer X')

@section('content')

@php
    // Temporary local demo data until the backend supplies dashboard metrics.
    if (app()->environment('local') && !isset($monitors)) {
        $monitors = require resource_path('views/monitors/demo-data.php');
        $totalMonitors = $monitors->count();
        $upMonitors = $monitors->where('is_active', true)->where('status', 'up')->count();
        $downMonitors = $monitors->where('is_active', true)->where('status', 'down')->count();
        $monitor = $monitors->first();
        $validCertificates = $monitors->filter(fn ($item) => ($item->ssl_days_remaining ?? null) !== null && $item->ssl_days_remaining > 14)->count();
        $expiringCertificates = $monitors->filter(fn ($item) => ($item->ssl_days_remaining ?? null) !== null && $item->ssl_days_remaining <= 14)->count();
        $recentAlerts = require resource_path('views/alerts/demo-alerts.php');
        require resource_path('views/monitors/demo-performance.php');
    }
@endphp

<div x-data="{ period: '24h' }" class="space-y-6">

    <!-- Page Header -->
    <div class="flex flex-col gap-4 sm:flex-row
                sm:items-center sm:justify-between">

        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                Dashboard
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Overview of uptime, latency, and SSL certificates.
            </p>
        </div>

        <!-- Time Filter -->
        <div class="flex w-fit gap-1 rounded-xl border
                    border-slate-200 bg-white p-1 shadow-sm">

            @foreach (['24h' => '24 Hours', '7d' => '7 Days', '30d' => '30 Days'] as $key => $label)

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

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

        <!-- Total Monitors -->
        <div class="rounded-2xl border border-slate-200
                    bg-white p-5 shadow-sm transition
                    hover:shadow-md">

            <div class="flex items-center justify-between">

                <p class="text-sm font-medium text-slate-500">
                    Total Monitors
                </p>

                <div class="flex h-10 w-10 items-center justify-center
                            rounded-xl bg-indigo-50 text-indigo-600">

                    <svg class="h-5 w-5"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.8">

                        <circle cx="12" cy="12" r="9"/>

                        <path d="M3 12h18 M12 3a15 15 0 010 18
                                 M12 3a15 15 0 000 18"/>

                    </svg>

                </div>
            </div>

            <h2 class="mt-3 text-3xl font-bold text-slate-900">
                {{ $totalMonitors ?? '—' }}
            </h2>

            <div class="mt-4 flex items-center gap-2">

                <span class="rounded-full bg-emerald-50 px-2.5
                             py-1 text-xs font-medium text-emerald-700">

                    ● {{ $upMonitors ?? '—' }} Up

                </span>

                <span class="rounded-full bg-rose-50 px-2.5
                             py-1 text-xs font-medium text-rose-600">

                    ● {{ $downMonitors ?? '—' }} Down

                </span>

            </div>

        </div>

        <!-- Uptime Ratio -->
        <div class="rounded-2xl border border-slate-200
                    bg-white p-5 shadow-sm transition
                    hover:shadow-md">

            <div class="flex items-center justify-between">

                <p class="text-sm font-medium text-slate-500">
                    Uptime Ratio
                </p>

                <div class="flex h-10 w-10 items-center justify-center
                            rounded-xl bg-emerald-50 text-emerald-600">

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

            <h2 class="mt-3 text-3xl font-bold text-slate-900">

                @foreach (['24h', '7d', '30d'] as $key)

                    <span x-show="period === '{{ $key }}'"
                          x-cloak>

                        {{ isset($uptimeRatio[$key])
                            ? $uptimeRatio[$key] . '%'
                            : '—' }}

                    </span>

                @endforeach

            </h2>

            <div class="mt-4 flex items-center gap-2">

                <span class="rounded-full bg-slate-100 px-2.5
                             py-1 text-xs font-medium text-slate-500">

                    @foreach (['24h', '7d', '30d'] as $key)

                        <span x-show="period === '{{ $key }}'"
                              x-cloak>

                            {{ $uptimeStatus[$key] ?? 'No data' }}

                        </span>

                    @endforeach

                </span>

                <span class="text-xs text-slate-500"
                      x-text="'Last ' + period">
                </span>

            </div>

        </div>

        <!-- Average Response Time -->
        <div class="rounded-2xl border border-slate-200
                    bg-white p-5 shadow-sm transition
                    hover:shadow-md">

            <div class="flex items-center justify-between">

                <p class="text-sm font-medium text-slate-500">
                    Avg. Response Time
                </p>

                <div class="flex h-10 w-10 items-center justify-center
                            rounded-xl bg-blue-50 text-blue-600">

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

            <h2 class="mt-3 text-3xl font-bold text-slate-900">

                @foreach (['24h', '7d', '30d'] as $key)

                    <span x-show="period === '{{ $key }}'"
                          x-cloak>

                        {{ $avgResponseTime[$key] ?? '—' }}

                        @isset($avgResponseTime[$key])

                            <span class="text-base font-medium
                                         text-slate-400">
                                ms
                            </span>

                        @endisset

                    </span>

                @endforeach

            </h2>

            <div class="mt-4 flex items-center gap-2">

                <span class="rounded-full bg-slate-100 px-2.5
                             py-1 text-xs font-medium text-slate-500">

                    @foreach (['24h', '7d', '30d'] as $key)

                        <span x-show="period === '{{ $key }}'"
                              x-cloak>

                            {{ $responseStatus[$key] ?? 'No data' }}

                        </span>

                    @endforeach

                </span>

                <span class="text-xs text-slate-500">
                    Average latency
                </span>

            </div>

        </div>

        <!-- SSL Certificates -->
        <div class="rounded-2xl border border-slate-200
                    bg-white p-5 shadow-sm transition
                    hover:shadow-md">

            <div class="flex items-center justify-between">

                <p class="text-sm font-medium text-slate-500">
                    SSL Certificates
                </p>

                <div class="flex h-10 w-10 items-center justify-center
                            rounded-xl bg-amber-50 text-amber-600">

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

            <h2 class="mt-3 text-3xl font-bold text-slate-900">

                {{ $validCertificates ?? '—' }}

                <span class="text-base font-medium text-slate-400">
                    Valid
                </span>

            </h2>

            <div class="mt-4 flex items-center gap-2">

                <span class="rounded-full bg-amber-50 px-2.5
                             py-1 text-xs font-medium text-amber-700">

                    {{ $expiringCertificates ?? '—' }} Expiring Soon

                </span>

            </div>

        </div>

    </div>

   <!-- Response Time & Recent Alerts -->
<div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

    <!-- Response Time Chart -->
    <div class="rounded-2xl border border-slate-200
                bg-white p-6 shadow-sm xl:col-span-2">

        <!-- Chart Header -->
        <div class="flex flex-wrap items-center
                    justify-between gap-3">

            <div>
                <h3 class="text-base font-semibold text-slate-900">
                    Response Time
                </h3>

                <p class="mt-1 text-xs text-slate-500">
                    Average response time in milliseconds
                </p>
            </div>

            <div class="flex items-center gap-2">
                <span class="h-2.5 w-2.5 rounded-full
                             bg-indigo-500">
                </span>

                <span class="text-xs font-medium text-slate-500">
                    Avg. Latency
                </span>
            </div>

        </div>

        <!-- Chart Area -->
        <div class="relative mt-6 h-72"
             x-data="responseChart(@js($responseTimeData ?? []))"
             x-effect="renderChart(period)">

            <canvas x-ref="canvas"
                    x-show="hasData"
                    aria-label="Response time chart"
                    role="img">
            </canvas>

            <!-- Empty State -->
            <div x-show="!hasData"
                 class="absolute inset-0 flex flex-col
                        items-center justify-center
                        rounded-xl border border-dashed
                        border-slate-200 bg-slate-50/60">

                <div class="mb-4 flex h-16 w-16 items-center
                            justify-center rounded-2xl
                            bg-indigo-50 text-indigo-400">

                    <svg class="h-8 w-8"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.5">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M3 3v18h18 M7 14l4-4
                                 4 4 6-7"/>

                    </svg>

                </div>

                <h4 class="text-sm font-semibold text-slate-700">
                    No response time data
                </h4>

                <p class="mt-1 px-4 text-center text-xs text-slate-400">
                    Response times will appear when monitoring starts.
                </p>

            </div>

        </div>

    </div>

    <!-- Recent Alerts -->
    <div class="flex flex-col rounded-2xl border
                border-slate-200 bg-white p-6 shadow-sm">

        <!-- Header -->
        <div class="flex items-center justify-between">

            <h3 class="text-base font-semibold text-slate-900">
                Recent Alerts
            </h3>

            <div class="flex h-9 w-9 items-center justify-center
                        rounded-xl bg-indigo-50 text-indigo-500">

                <svg class="h-5 w-5"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="1.8">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M18 8a6 6 0 00-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9 M10 21h4"/>

                </svg>

            </div>

        </div>

        <!-- Alerts List -->
        <div class="mt-4 flex flex-1 flex-col">

            @forelse ($recentAlerts ?? [] as $alert)

                <div class="flex items-start gap-3 border-b
                            border-slate-100 py-4">

                    <span @class([
                        'mt-1.5 h-2.5 w-2.5 shrink-0 rounded-full',
                        'bg-rose-500' => $alert->type === 'down',
                        'bg-emerald-500' => $alert->type === 'recovery',
                        'bg-amber-500' => $alert->type === 'ssl',
                        'bg-indigo-500' => $alert->type === 'test',
                    ])></span>

                    <div class="min-w-0">

                        <p class="text-sm font-semibold text-slate-800">
                            {{ ucfirst($alert->type) }}
                        </p>

                        <p class="mt-1 break-words text-xs text-slate-500">
                            {{ $alert->message ?? '—' }}
                        </p>

                        <p class="mt-1 text-xs text-slate-400">
                            {{ $alert->sent_at ?? '—' }}
                        </p>

                    </div>

                </div>

            @empty

                <!-- Empty State -->
                <div class="flex min-h-52 flex-1 flex-col
                            items-center justify-center py-8">

                    <div class="mb-4 flex h-14 w-14 items-center
                                justify-center rounded-full
                                bg-slate-100 text-slate-400">

                        <svg class="h-7 w-7"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="1.5">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M18 8a6 6 0 00-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9 M10 21h4"/>

                        </svg>

                    </div>

                    <h4 class="text-sm font-semibold text-slate-700">
                        No recent alerts
                    </h4>

                    <p class="mt-1 text-center text-xs text-slate-400">
                        Your latest alerts will appear here.
                    </p>

                </div>

            @endforelse

        </div>

        <!-- View All Alerts -->
        <a href="{{ route('alerts.index') }}"
           class="mt-4 block rounded-xl bg-indigo-50
                  px-4 py-3 text-center text-sm font-semibold
                  text-indigo-600 transition hover:bg-indigo-100">

            View All Alerts →

        </a>

    </div>

</div>
    <!-- Monitors Table -->
<div class="overflow-hidden rounded-2xl border
            border-slate-200 bg-white shadow-sm">

    <!-- Table Header -->
    <div class="flex items-center justify-between
                border-b border-slate-100 px-6 py-5">

        <div>
            <h3 class="text-base font-semibold text-slate-900">
                Monitors
            </h3>

            <p class="mt-1 text-xs text-slate-500">
                Monitor your services and their availability.
            </p>
        </div>

        <a href="{{ route('monitors.index') }}"
           class="text-sm font-semibold text-indigo-600
                  transition hover:text-indigo-800">

            View All →

        </a>

    </div>

    <!-- Responsive Table -->
    <div class="overflow-x-auto">

        <table class="w-full min-w-[800px] text-left">

            <thead>
                <tr class="border-b border-slate-100 bg-slate-50">

                    <th class="px-6 py-4 text-xs font-semibold
                               text-slate-500">
                        Monitor
                    </th>

                    <th class="px-6 py-4 text-xs font-semibold
                               text-slate-500">
                        Status
                    </th>

                    <th class="px-6 py-4 text-xs font-semibold
                               text-slate-500">
                        Latency
                    </th>

                    <th class="px-6 py-4 text-xs font-semibold
                               text-slate-500">
                        30-Day Uptime
                    </th>

                    <th class="px-6 py-4 text-xs font-semibold
                               text-slate-500">
                        SSL Certificate
                    </th>

                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">

                @forelse ($monitors ?? [] as $monitor)

                    <tr class="transition hover:bg-slate-50">

                        <!-- Monitor Name -->
                        <td class="px-6 py-4">

                            <div class="flex items-center gap-3">

                                <div class="flex h-10 w-10 shrink-0
                                            items-center justify-center
                                            rounded-xl bg-indigo-50
                                            text-indigo-600">

                                    <svg class="h-5 w-5"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor"
                                         stroke-width="1.7">

                                        <circle cx="12" cy="12" r="9"/>

                                        <path d="M3 12h18
                                                 M12 3a15 15 0 010 18
                                                 M12 3a15 15 0 000 18"/>

                                    </svg>

                                </div>

                                <div>

                                    <a href="{{ route('monitors.show', $monitor->id) }}"
                                       class="text-sm font-semibold
                                              text-slate-800
                                              hover:text-indigo-600">

                                        {{ $monitor->name ?? '—' }}

                                    </a>

                                    <p class="mt-1 max-w-48 truncate
                                              text-xs text-slate-400">

                                        {{ $monitor->url ?? '—' }}

                                    </p>

                                </div>

                            </div>

                        </td>

                        <!-- Monitor Status -->
                        <td class="px-6 py-4">

                            @if (isset($monitor->is_active) && !$monitor->is_active)

                                <span class="rounded-full bg-slate-100
                                             px-3 py-1 text-xs
                                             font-medium text-slate-500">
                                    ● Paused
                                </span>

                            @elseif (($monitor->status ?? null) === 'up')

                                <span class="rounded-full bg-emerald-50
                                             px-3 py-1 text-xs
                                             font-medium text-emerald-700">
                                    ● Up
                                </span>

                            @elseif (($monitor->status ?? null) === 'down')

                                <span class="rounded-full bg-rose-50
                                             px-3 py-1 text-xs
                                             font-medium text-rose-600">
                                    ● Down
                                </span>

                            @else

                                <span class="rounded-full bg-slate-100
                                             px-3 py-1 text-xs
                                             font-medium text-slate-500">
                                    ● Pending
                                </span>

                            @endif

                        </td>

                        <!-- Response Time -->
                        <td class="px-6 py-4">

                            <span class="text-sm font-medium
                                         text-slate-700">

                                {{ isset($monitor->response_time_ms)
                                    ? $monitor->response_time_ms . ' ms'
                                    : '—' }}

                            </span>

                        </td>

                        <!-- 30-Day Uptime -->
                        <td class="px-6 py-4">

                            <div class="flex items-center gap-3">

                                <div class="flex items-center gap-0.5">

                                    @for ($i = 29; $i >= 0; $i--)

                                        @php
                                            $date = now()->subDays($i)->toDateString();

                                            $uptime = $monitor->daily_uptime[$date] ?? null;
                                        @endphp

                                        <div
                                            title="{{ $date }} — {{ $uptime !== null ? $uptime . '%' : 'No data' }}"

                                            @class([
                                                'h-6 w-1 rounded-sm',
                                                'bg-slate-200' => $uptime === null,
                                                'bg-emerald-500' => $uptime !== null && $uptime >= 100,
                                                'bg-amber-400' => $uptime !== null && $uptime > 0 && $uptime < 100,
                                                'bg-rose-500' => $uptime !== null && $uptime <= 0,
                                            ])>
                                        </div>

                                    @endfor

                                </div>

                                <span class="text-xs font-semibold
                                             text-slate-700">

                                    {{ isset($monitor->uptime_30d)
                                        ? $monitor->uptime_30d . '%'
                                        : '—' }}

                                </span>

                            </div>

                        </td>

                        <!-- SSL Certificate -->
                        <td class="px-6 py-4">

                            @if (isset($monitor->ssl_days_remaining))

                                @if ($monitor->ssl_days_remaining < 0)

                                    <span class="rounded-full bg-rose-50
                                                 px-3 py-1 text-xs
                                                 font-medium text-rose-600">

                                        Expired

                                    </span>

                                @elseif ($monitor->ssl_days_remaining <= 14)

                                    <span class="rounded-full bg-amber-50
                                                 px-3 py-1 text-xs
                                                 font-medium text-amber-700">

                                        {{ $monitor->ssl_days_remaining }} days left

                                    </span>

                                @else

                                    <span class="rounded-full bg-emerald-50
                                                 px-3 py-1 text-xs
                                                 font-medium text-emerald-700">

                                        Valid · {{ $monitor->ssl_days_remaining }} days

                                    </span>

                                @endif

                            @else

                                <span class="text-sm text-slate-400">
                                    —
                                </span>

                            @endif

                        </td>

                    </tr>

                @empty

                    <!-- Empty State -->
                    <tr>

                        <td colspan="5" class="px-6 py-14">

                            <div class="flex flex-col items-center
                                        justify-center text-center">

                                <div class="mb-4 flex h-16 w-16
                                            items-center justify-center
                                            rounded-2xl bg-indigo-50
                                            text-indigo-400">

                                    <svg class="h-8 w-8"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor"
                                         stroke-width="1.5">

                                        <rect x="3" y="4"
                                              width="18" height="13"
                                              rx="2"/>

                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              d="M8 21h8 M12 17v4
                                                 M6 11h3l2-4 3 7 2-3h2"/>

                                    </svg>

                                </div>

                                <h4 class="text-base font-semibold
                                           text-slate-800">

                                    No monitors yet

                                </h4>

                                <p class="mt-2 text-sm text-slate-400">

                                    Add your first monitor to start tracking uptime.

                                </p>

                                <a href="{{ route('monitors.create') }}"
                                   class="mt-5 inline-flex items-center
                                          gap-2 rounded-xl bg-brand-500
                                          px-5 py-3 text-sm font-medium
                                          text-white shadow-md
                                          shadow-indigo-500/20
                                          transition hover:bg-brand-600">

                                    <svg class="h-4 w-4"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor"
                                         stroke-width="2">

                                        <path stroke-linecap="round"
                                              d="M12 5v14M5 12h14"/>

                                    </svg>

                                    Add Monitor

                                </a>

                            </div>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

</div>

@endsection