@extends('layouts.app')

@section('title', 'Incidents — Observer X')

@section('content')

@php

    // Temporary local demo data
    if (app()->environment('local') && !isset($incidents)) {

        $incidents = require resource_path(
            'views/incidents/demo-incidents.php'
        );
    }

    $hasIncidentData = isset($incidents);

    $incidentList = collect($incidents ?? []);

    $totalIncidents = $incidentList->count();

    $ongoingIncidents = $incidentList
        ->whereNull('resolved_at')
        ->count();

    $resolvedIncidents = $incidentList
        ->whereNotNull('resolved_at')
        ->count();

    $averageDuration = $incidentList
        ->whereNotNull('duration_sec')
        ->avg('duration_sec');

    $incidentRows = $incidentList->map(function ($incident) {

        $duration = $incident->duration_sec;

        return [
            'id' => $incident->id,

            'monitor_name' => $incident->monitor_name ?? '—',

            'monitor_url' => $incident->monitor_url ?? '',

            'cause' => $incident->cause ?? '—',

            'status' => $incident->resolved_at
                ? 'resolved'
                : 'ongoing',

            'started_at' => $incident->started_at
                ? \Illuminate\Support\Carbon::parse($incident->started_at)
                    ->format('d M Y, H:i')
                : '—',

            'resolved_at' => $incident->resolved_at
                ? \Illuminate\Support\Carbon::parse($incident->resolved_at)
                    ->format('d M Y, H:i')
                : null,

            'duration' => $duration !== null
                ? intdiv($duration, 60) . 'm ' . ($duration % 60) . 's'
                : 'Ongoing',

            'show_url' => route('incidents.show', $incident->id),

            'monitor_link' => route(
                'monitors.show',
                $incident->monitor_id
            ),
        ];

    })->values();

@endphp

<div
    x-data="{
        search: '',
        status: 'all',
        incidents: @js($incidentRows),

        get filteredIncidents() {

            const query = this.search.trim().toLowerCase();

            return this.incidents.filter(incident => {

                const matchesSearch =
                    incident.monitor_name.toLowerCase().includes(query) ||
                    incident.cause.toLowerCase().includes(query) ||
                    incident.monitor_url.toLowerCase().includes(query);

                const matchesStatus =
                    this.status === 'all' ||
                    incident.status === this.status;

                return matchesSearch && matchesStatus;
            });
        }
    }"
    class="space-y-6"
>

    <!-- Page Header -->
    <div>

        <h1 class="text-2xl font-bold tracking-tight text-slate-900">
            Incidents
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Track service outages, downtime, and recovery history.
        </p>

    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

        <!-- Total Incidents -->
        <div class="rounded-2xl border border-slate-200
                    bg-white p-5 shadow-sm transition
                    hover:shadow-md">

            <div class="flex items-center justify-between">

                <p class="text-sm font-medium text-slate-500">
                    Total Incidents
                </p>

                <div class="flex h-10 w-10 items-center
                            justify-center rounded-xl
                            bg-indigo-50 text-indigo-600">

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

            <h2 class="mt-3 text-3xl font-bold text-slate-900">

                {{ $hasIncidentData ? $totalIncidents : '—' }}

            </h2>

            <p class="mt-3 text-xs text-slate-400">
                All recorded incidents
            </p>

        </div>

        <!-- Ongoing Incidents -->
        <div class="rounded-2xl border border-slate-200
                    bg-white p-5 shadow-sm transition
                    hover:shadow-md">

            <div class="flex items-center justify-between">

                <p class="text-sm font-medium text-slate-500">
                    Ongoing
                </p>

                <div class="flex h-10 w-10 items-center
                            justify-center rounded-xl
                            bg-rose-50 text-rose-600">

                    <svg class="h-5 w-5"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.8">

                        <circle cx="12" cy="12" r="9"/>

                        <path stroke-linecap="round"
                              d="M12 7v6M12 17h.01"/>

                    </svg>

                </div>

            </div>

            <h2 class="mt-3 text-3xl font-bold text-rose-600">

                {{ $hasIncidentData ? $ongoingIncidents : '—' }}

            </h2>

            <p class="mt-3 text-xs text-slate-400">
                Currently unresolved
            </p>

        </div>

        <!-- Resolved Incidents -->
        <div class="rounded-2xl border border-slate-200
                    bg-white p-5 shadow-sm transition
                    hover:shadow-md">

            <div class="flex items-center justify-between">

                <p class="text-sm font-medium text-slate-500">
                    Resolved
                </p>

                <div class="flex h-10 w-10 items-center
                            justify-center rounded-xl
                            bg-emerald-50 text-emerald-600">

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

                {{ $hasIncidentData ? $resolvedIncidents : '—' }}

            </h2>

            <p class="mt-3 text-xs text-slate-400">
                Successfully recovered
            </p>

        </div>

        <!-- Average Duration -->
        <div class="rounded-2xl border border-slate-200
                    bg-white p-5 shadow-sm transition
                    hover:shadow-md">

            <div class="flex items-center justify-between">

                <p class="text-sm font-medium text-slate-500">
                    Avg. Downtime
                </p>

                <div class="flex h-10 w-10 items-center
                            justify-center rounded-xl
                            bg-amber-50 text-amber-600">

                    <svg class="h-5 w-5"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.8">

                        <circle cx="12" cy="12" r="9"/>

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M12 7v5l4 2"/>

                    </svg>

                </div>

            </div>

            <h2 class="mt-3 text-3xl font-bold text-slate-900">

                @if ($averageDuration !== null)

                    {{ intdiv((int) round($averageDuration), 60) }}m
                    {{ (int) round($averageDuration) % 60 }}s

                @else

                    —

                @endif

            </h2>

            <p class="mt-3 text-xs text-slate-400">
                Average recovery time
            </p>

        </div>

    </div>

    <!-- Incidents Container -->
    <div class="overflow-hidden rounded-2xl border
                border-slate-200 bg-white shadow-sm">

        <!-- Search and Filters -->
        <div class="flex flex-col gap-4 border-b
                    border-slate-100 p-5 sm:flex-row
                    sm:items-center sm:justify-between">

            <!-- Search -->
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
                    placeholder="Search monitors or causes..."
                    aria-label="Search incidents"
                    class="h-11 w-full rounded-xl border
                           border-slate-200 bg-white
                           pl-12 pr-4 text-sm text-slate-700
                           outline-none transition
                           placeholder:text-slate-400
                           focus:border-indigo-400
                           focus:ring-4 focus:ring-indigo-500/10">

            </div>

            <!-- Filters -->
            <div class="flex items-center gap-3">

                <select
                    x-model="status"
                    aria-label="Filter incidents by status"
                    class="h-11 w-full rounded-xl border
                           border-slate-200 bg-white px-4
                           text-sm text-slate-600 outline-none
                           focus:border-indigo-400
                           focus:ring-4 focus:ring-indigo-500/10
                           sm:w-44">

                    <option value="all">All Statuses</option>
                    <option value="ongoing">Ongoing</option>
                    <option value="resolved">Resolved</option>

                </select>

                <!-- Reset Filters -->
                <button
                    type="button"
                    @click="search = ''; status = 'all'"
                    title="Reset Filters"
                    aria-label="Reset filters"
                    class="flex h-11 w-11 shrink-0 items-center
                           justify-center rounded-xl border
                           border-slate-200 text-slate-500
                           transition hover:bg-indigo-50
                           hover:text-indigo-600">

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

        <!-- Incidents Table -->
        <div class="overflow-x-auto">

            <table class="w-full min-w-[950px] text-left">

                <thead>

                    <tr class="border-b border-slate-100 bg-slate-50">

                        @foreach ([
                            'Monitor',
                            'Status',
                            'Cause',
                            'Started At',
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

                    <template
                        x-for="incident in filteredIncidents"
                        :key="incident.id">

                        <tr class="transition hover:bg-slate-50">

                            <!-- Monitor -->
                            <td class="px-6 py-5">

                                <div class="flex items-center gap-3">

                                    <div
                                        class="flex h-10 w-10 shrink-0
                                               items-center justify-center
                                               rounded-xl"

                                        :class="incident.status === 'ongoing'
                                            ? 'bg-rose-50 text-rose-600'
                                            : 'bg-emerald-50 text-emerald-600'">

                                        <svg class="h-5 w-5"
                                             fill="none"
                                             viewBox="0 0 24 24"
                                             stroke="currentColor"
                                             stroke-width="1.8">

                                            <circle cx="12" cy="12" r="9"/>

                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"

                                                :d="incident.status === 'ongoing'
                                                    ? 'M12 7v6M12 17h.01'
                                                    : 'M8 12l3 3 5-6'"/>

                                        </svg>

                                    </div>

                                    <div>

                                        <a
                                            :href="incident.monitor_link"
                                            x-text="incident.monitor_name"
                                            class="text-sm font-semibold
                                                   text-slate-800
                                                   hover:text-indigo-600">
                                        </a>

                                        <p
                                            x-text="incident.monitor_url"
                                            class="mt-1 max-w-44 truncate
                                                   text-xs text-slate-400">
                                        </p>

                                    </div>

                                </div>

                            </td>

                            <!-- Status -->
                            <td class="px-6 py-5">

                                <span
                                    class="inline-flex items-center gap-2
                                           rounded-full px-3 py-1
                                           text-xs font-semibold capitalize"

                                    :class="incident.status === 'ongoing'
                                        ? 'bg-rose-50 text-rose-600'
                                        : 'bg-emerald-50 text-emerald-700'">

                                    <span
                                        class="h-2 w-2 rounded-full bg-current"
                                        :class="incident.status === 'ongoing'
                                            ? 'animate-pulse' : ''">
                                    </span>

                                    <span x-text="incident.status"></span>

                                </span>

                            </td>

                            <!-- Cause -->
                            <td class="px-6 py-5">

                                <p
                                    x-text="incident.cause"
                                    class="max-w-48 text-sm
                                           font-medium text-slate-600">
                                </p>

                            </td>

                            <!-- Started At -->
                            <td class="px-6 py-5">

                                <p
                                    x-text="incident.started_at"
                                    class="whitespace-nowrap text-sm
                                           text-slate-600">
                                </p>

                            </td>

                            <!-- Duration -->
                            <td class="px-6 py-5">

                                <span
                                    x-text="incident.duration"
                                    class="whitespace-nowrap text-sm
                                           font-semibold"

                                    :class="incident.status === 'ongoing'
                                        ? 'text-rose-600'
                                        : 'text-slate-700'">
                                </span>

                            </td>

                            <!-- Details -->
                            <td class="px-6 py-5">

                                <a
                                    :href="incident.show_url"
                                    title="View Incident"
                                    aria-label="View incident details"
                                    class="inline-flex h-9 w-9
                                           items-center justify-center
                                           rounded-lg border
                                           border-slate-200 text-slate-500
                                           transition hover:border-indigo-200
                                           hover:bg-indigo-50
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

                            </td>

                        </tr>

                    </template>

                    <!-- Empty State -->
                    <tr x-show="incidents.length === 0" x-cloak>

                        <td colspan="6" class="px-6 py-16">

                            <div class="flex flex-col items-center
                                        justify-center text-center">

                                <div class="mb-4 flex h-16 w-16
                                            items-center justify-center
                                            rounded-full bg-emerald-50
                                            text-emerald-600">

                                    <svg class="h-8 w-8"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor"
                                         stroke-width="1.7">

                                        <circle cx="12" cy="12" r="9"/>

                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              d="M8 12l3 3 5-6"/>

                                    </svg>

                                </div>

                                <h3 class="text-base font-semibold
                                           text-slate-800">

                                    No incidents recorded

                                </h3>

                                <p class="mt-2 text-sm text-slate-400">

                                    Incident history will appear here.

                                </p>

                            </div>

                        </td>

                    </tr>

                    <!-- No Search Results -->
                    <tr
                        x-show="incidents.length > 0 &&
                                filteredIncidents.length === 0"
                        x-cloak>

                        <td colspan="6"
                            class="px-6 py-14 text-center">

                            <h3 class="text-base font-semibold
                                       text-slate-700">

                                No matching incidents

                            </h3>

                            <p class="mt-2 text-sm text-slate-400">

                                Try another search or filter.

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
        <div class="border-t border-slate-100 px-6 py-4">

            <p class="text-sm text-slate-500">

                Showing

                <span class="font-semibold text-slate-700"
                      x-text="filteredIncidents.length">
                </span>

                of

                <span class="font-semibold text-slate-700"
                      x-text="incidents.length">
                </span>

                incidents

            </p>

        </div>

    </div>

</div>

@endsection