@extends('layouts.app')

@section('title', 'Monitors — Observer X')

@section('content')

@php
      // Temporary local demo data
    if (app()->environment('local') && !isset($monitors)) {

        $monitors = require resource_path('views/monitors/demo-data.php');

        $totalMonitors = $monitors->count();

        $upMonitors = $monitors
            ->where('is_active', true)
            ->where('status', 'up')
            ->count();

        $downMonitors = $monitors
            ->where('is_active', true)
            ->where('status', 'down')
            ->count();

        $pausedMonitors = $monitors
            ->where('is_active', false)
            ->count();
    }

    $monitorRows = collect($monitors ?? [])->map(function ($monitor) {
        return [
            'id' => $monitor->id,
            'name' => $monitor->name ?? '',
            'url' => $monitor->url ?? '',
            'status' => isset($monitor->is_active) && !$monitor->is_active
                ? 'paused'
                : ($monitor->status ?? 'pending'),
            'response_time' => $monitor->response_time_ms ?? null,
            'uptime' => $monitor->uptime_30d ?? null,
            'interval' => $monitor->interval_sec ?? null,
            'show_url' => route('monitors.show', $monitor->id),
            'edit_url' => route('monitors.edit', $monitor->id),
        ];
    })->values();

    $initialSearch = request()->string('search')->toString();
@endphp

<div
    x-data="{
        search: @js($initialSearch),
        status: 'all',
        monitors: @js($monitorRows),

        get filteredMonitors() {
            const query = this.search.trim().toLowerCase();

            return this.monitors.filter(monitor => {
                const matchesSearch =
                    monitor.name.toLowerCase().includes(query) ||
                    monitor.url.toLowerCase().includes(query);

                const matchesStatus =
                    this.status === 'all' ||
                    monitor.status === this.status;

                return matchesSearch && matchesStatus;
            });
        }
    }"
    class="space-y-6"
>

    <!-- Page Header -->
    <div class="flex flex-col gap-4 sm:flex-row
                sm:items-center sm:justify-between">

        <div>

            <h1 class="text-2xl font-bold tracking-tight
                       text-slate-900">
                Monitors
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Manage your websites, APIs, and monitoring services.
            </p>

        </div>

        <!-- Add Monitor Button -->
        <a href="{{ route('monitors.create') }}"
           class="inline-flex w-fit items-center justify-center
                  gap-2 rounded-xl bg-brand-500 px-5 py-3
                  text-sm font-semibold text-white
                  shadow-md shadow-indigo-500/20
                  transition hover:bg-brand-600">

            <svg class="h-5 w-5"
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

    <!-- Statistics -->
    <div class="grid grid-cols-2 gap-4 xl:grid-cols-4">

        <!-- Total Monitors -->
        <div class="rounded-2xl border border-slate-200
                    bg-white p-5 shadow-sm">

            <div class="flex items-center justify-between">

                <span class="text-sm font-medium text-slate-500">
                    Total Monitors
                </span>

                <div class="flex h-9 w-9 items-center justify-center
                            rounded-xl bg-indigo-50 text-indigo-600">

                    <svg class="h-5 w-5"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.8">

                        <rect x="3" y="4" width="18"
                              height="13" rx="2"/>

                        <path d="M8 21h8M12 17v4"/>

                    </svg>

                </div>

            </div>

            <h2 class="mt-3 text-3xl font-bold text-slate-900">
                {{ $totalMonitors ?? '—' }}
            </h2>

        </div>

        <!-- Up -->
        <div class="rounded-2xl border border-slate-200
                    bg-white p-5 shadow-sm">

            <div class="flex items-center justify-between">

                <span class="text-sm font-medium text-slate-500">
                    Up
                </span>

                <div class="flex h-9 w-9 items-center justify-center
                            rounded-xl bg-emerald-50 text-emerald-600">

                    <svg class="h-5 w-5"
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

            </div>

            <h2 class="mt-3 text-3xl font-bold text-emerald-600">
                {{ $upMonitors ?? '—' }}
            </h2>

        </div>

        <!-- Down -->
        <div class="rounded-2xl border border-slate-200
                    bg-white p-5 shadow-sm">

            <div class="flex items-center justify-between">

                <span class="text-sm font-medium text-slate-500">
                    Down
                </span>

                <div class="flex h-9 w-9 items-center justify-center
                            rounded-xl bg-rose-50 text-rose-600">

                    <svg class="h-5 w-5"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.8">

                        <circle cx="12" cy="12" r="9"/>

                        <path stroke-linecap="round"
                              d="M9 9l6 6M15 9l-6 6"/>

                    </svg>

                </div>

            </div>

            <h2 class="mt-3 text-3xl font-bold text-rose-600">
                {{ $downMonitors ?? '—' }}
            </h2>

        </div>

        <!-- Paused -->
        <div class="rounded-2xl border border-slate-200
                    bg-white p-5 shadow-sm">

            <div class="flex items-center justify-between">

                <span class="text-sm font-medium text-slate-500">
                    Paused
                </span>

                <div class="flex h-9 w-9 items-center justify-center
                            rounded-xl bg-amber-50 text-amber-600">

                    <svg class="h-5 w-5"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.8">

                        <circle cx="12" cy="12" r="9"/>

                        <path stroke-linecap="round"
                              d="M10 8v8M14 8v8"/>

                    </svg>

                </div>

            </div>

            <h2 class="mt-3 text-3xl font-bold text-amber-600">
                {{ $pausedMonitors ?? '—' }}
            </h2>

        </div>

    </div>

    <!-- Monitors Container -->
    <div class="overflow-hidden rounded-2xl border
                border-slate-200 bg-white shadow-sm">

        <!-- Search and Filters -->
        <div class="flex flex-col gap-4 border-b
                    border-slate-100 p-5 sm:flex-row
                    sm:items-center sm:justify-between">

            <!-- Search Input -->
            <div class="relative w-full sm:max-w-sm">

                <svg class="absolute left-4 top-1/2 h-5 w-5
                            -translate-y-1/2 text-slate-400"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="1.8">

                    <circle cx="11" cy="11" r="7"/>

                    <path stroke-linecap="round"
                          d="M16 16l5 5"/>

                </svg>

                <input
                    type="search"
                    x-model.debounce.250ms="search"
                    placeholder="Search by name or URL..."
                    aria-label="Search monitors"
                    class="h-11 w-full rounded-xl border
                           border-slate-200 bg-white
                           pl-12 pr-4 text-sm
                           text-slate-700 outline-none
                           transition placeholder:text-slate-400
                           focus:border-indigo-400
                           focus:ring-4 focus:ring-indigo-500/10">

            </div>

            <!-- Status Filter -->
            <div class="flex items-center gap-3">

                <select
                    x-model="status"
                    aria-label="Filter by status"
                    class="h-11 w-full rounded-xl border
                           border-slate-200 bg-white px-4
                           text-sm text-slate-600 outline-none
                           transition focus:border-indigo-400
                           focus:ring-4 focus:ring-indigo-500/10
                           sm:w-44">

                    <option value="all">All Statuses</option>
                    <option value="up">Up</option>
                    <option value="down">Down</option>
                    <option value="paused">Paused</option>
                    <option value="pending">Pending</option>

                </select>

                <!-- Reset Filters -->
                <button
                    type="button"
                    @click="search = ''; status = 'all'"
                    class="flex h-11 w-11 shrink-0 items-center
                           justify-center rounded-xl border
                           border-slate-200 text-slate-500
                           transition hover:bg-slate-50
                           hover:text-indigo-600"
                    title="Reset Filters"
                    aria-label="Reset filters">

                    <svg class="h-5 w-5"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.8">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M3 12a9 9 0 109-9
                                 9 9 0 00-6.74 3L3 9
                                 M3 3v6h6"/>

                    </svg>

                </button>

            </div>

        </div>

        <!-- Monitors Table -->
        <div class="overflow-x-auto">

            <table class="w-full min-w-[850px] text-left">

                <thead>

                    <tr class="border-b border-slate-100
                               bg-slate-50">

                        @foreach ([
                            'Monitor',
                            'Status',
                            'Response Time',
                            'Uptime (30d)',
                            'Check Interval',
                            'Actions'
                        ] as $heading)

                            <th class="px-6 py-4 text-xs
                                       font-semibold text-slate-500">

                                {{ $heading }}

                            </th>

                        @endforeach

                    </tr>

                </thead>

                <tbody class="divide-y divide-slate-100">

                    <!-- Dynamic Monitor Rows -->
                    <template x-for="monitor in filteredMonitors"
                              :key="monitor.id">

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

                                        <a :href="monitor.show_url"
                                           x-text="monitor.name || '—'"
                                           class="text-sm font-semibold
                                                  text-slate-800
                                                  hover:text-indigo-600">
                                        </a>

                                        <p x-text="monitor.url || '—'"
                                           class="mt-1 max-w-48 truncate
                                                  text-xs text-slate-400">
                                        </p>

                                    </div>

                                </div>

                            </td>

                            <!-- Status -->
                            <td class="px-6 py-4">

                                <span
                                    class="inline-flex items-center gap-1.5
                                           rounded-full px-3 py-1
                                           text-xs font-medium capitalize"

                                    :class="{
                                        'bg-emerald-50 text-emerald-700':
                                            monitor.status === 'up',

                                        'bg-rose-50 text-rose-600':
                                            monitor.status === 'down',

                                        'bg-amber-50 text-amber-700':
                                            monitor.status === 'paused',

                                        'bg-slate-100 text-slate-500':
                                            monitor.status === 'pending'
                                    }">

                                    <span class="h-1.5 w-1.5
                                                 rounded-full bg-current">
                                    </span>

                                    <span x-text="monitor.status"></span>

                                </span>

                            </td>

                            <!-- Response Time -->
                            <td class="px-6 py-4 text-sm text-slate-600">

                                <span
                                    x-text="monitor.response_time !== null
                                        ? monitor.response_time + ' ms'
                                        : '—'">
                                </span>

                            </td>

                            <!-- Uptime -->
                            <td class="px-6 py-4 text-sm font-medium
                                       text-slate-700">

                                <span
                                    x-text="monitor.uptime !== null
                                        ? monitor.uptime + '%'
                                        : '—'">
                                </span>

                            </td>

                            <!-- Check Interval -->
                            <td class="px-6 py-4 text-sm text-slate-600">

                                <span
                                    x-text="monitor.interval !== null
                                        ? monitor.interval + ' sec'
                                        : '—'">
                                </span>

                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4">

                                <div class="flex items-center gap-2">

                                    <!-- View Details -->
                                    <a :href="monitor.show_url"
                                       title="View Details"
                                       aria-label="View details"
                                       class="rounded-lg p-2 text-slate-500
                                              transition hover:bg-indigo-50
                                              hover:text-indigo-600">

                                        <svg class="h-5 w-5"
                                             fill="none"
                                             viewBox="0 0 24 24"
                                             stroke="currentColor"
                                             stroke-width="1.7">

                                            <path d="M2 12s4-7 10-7
                                                     10 7 10 7-4 7-10 7
                                                     S2 12 2 12z"/>

                                            <circle cx="12" cy="12" r="3"/>

                                        </svg>

                                    </a>

                                    <!-- Edit -->
                                    <a :href="monitor.edit_url"
                                       title="Edit Monitor"
                                       aria-label="Edit monitor"
                                       class="rounded-lg p-2 text-slate-500
                                              transition hover:bg-blue-50
                                              hover:text-blue-600">

                                        <svg class="h-5 w-5"
                                             fill="none"
                                             viewBox="0 0 24 24"
                                             stroke="currentColor"
                                             stroke-width="1.7">

                                            <path stroke-linejoin="round"
                                                  d="M4 16l12-12 4 4
                                                     -12 12H4v-4z
                                                     M14 6l4 4"/>

                                        </svg>

                                    </a>

                                    <!-- Pause / Resume -->
                                    <button
                                        type="button"
                                        disabled
                                        title="Awaiting backend integration"
                                        :aria-label="monitor.status === 'paused'
                                            ? 'Resume monitor'
                                            : 'Pause monitor'"
                                        class="cursor-not-allowed rounded-lg
                                               p-2 text-slate-400">

                                        <svg class="h-5 w-5"
                                             fill="none"
                                             viewBox="0 0 24 24"
                                             stroke="currentColor"
                                             stroke-width="1.8">

                                            <path
                                                :d="monitor.status === 'paused'
                                                    ? 'M8 5l11 7-11 7z'
                                                    : 'M8 5v14M16 5v14'"
                                                stroke-linecap="round"/>

                                        </svg>

                                    </button>

                                    <!-- Delete -->
                                    <button
                                        type="button"
                                        disabled
                                        title="Awaiting backend integration"
                                        aria-label="Delete monitor"
                                        class="cursor-not-allowed rounded-lg
                                               p-2 text-rose-300">

                                        <svg class="h-5 w-5"
                                             fill="none"
                                             viewBox="0 0 24 24"
                                             stroke="currentColor"
                                             stroke-width="1.7">

                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  d="M3 6h18 M9 6V3h6v3
                                                     M5 6l1 15h12l1-15
                                                     M10 10v7M14 10v7"/>

                                        </svg>

                                    </button>

                                </div>

                            </td>

                        </tr>

                    </template>

                    <!-- Empty State -->
                    <tr x-show="monitors.length === 0" x-cloak>

                        <td colspan="6" class="px-6 py-16">

                            <div class="flex flex-col items-center
                                        justify-center text-center">

                                <div class="mb-5 flex h-20 w-20
                                            items-center justify-center
                                            rounded-2xl bg-indigo-50
                                            text-indigo-500">

                                    <svg class="h-10 w-10"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor"
                                         stroke-width="1.5">

                                        <rect x="3" y="4" width="18"
                                              height="13" rx="2"/>

                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              d="M8 21h8M12 17v4
                                                 M6 11h3l2-4 3 7 2-3h2"/>

                                    </svg>

                                </div>

                                <h3 class="text-lg font-semibold
                                           text-slate-800">

                                    No monitors yet

                                </h3>

                                <p class="mt-2 max-w-sm text-sm
                                          leading-6 text-slate-500">

                                    Start monitoring your websites and APIs
                                    to track uptime and response times.

                                </p>

                                <a href="{{ route('monitors.create') }}"
                                   class="mt-6 inline-flex items-center
                                          gap-2 rounded-xl bg-brand-500
                                          px-5 py-3 text-sm font-medium
                                          text-white shadow-md
                                          shadow-indigo-500/20
                                          transition hover:bg-brand-600">

                                    <svg class="h-5 w-5"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor"
                                         stroke-width="2">

                                        <path stroke-linecap="round"
                                              d="M12 5v14M5 12h14"/>

                                    </svg>

                                    Add Your First Monitor

                                </a>

                            </div>

                        </td>

                    </tr>

                    <!-- No Search Results -->
                    <tr x-show="monitors.length > 0 &&
                                filteredMonitors.length === 0"
                        x-cloak>

                        <td colspan="6"
                            class="px-6 py-14 text-center">

                            <h3 class="text-base font-semibold
                                       text-slate-700">

                                No matching monitors

                            </h3>

                            <p class="mt-2 text-sm text-slate-400">
                                Try a different search or filter.
                            </p>

                            <button
                                type="button"
                                @click="search = ''; status = 'all'"
                                class="mt-4 text-sm font-semibold
                                       text-indigo-600 hover:underline">

                                Clear Filters

                            </button>

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

        <!-- Table Footer -->
        <div x-show="monitors.length > 0"
             x-cloak
             class="border-t border-slate-100 px-6 py-4">

            <p class="text-sm text-slate-500">

                Showing

                <span class="font-semibold text-slate-700"
                      x-text="filteredMonitors.length">
                </span>

                of

                <span class="font-semibold text-slate-700"
                      x-text="monitors.length">
                </span>

                monitors

            </p>

        </div>

    </div>

</div>

@endsection