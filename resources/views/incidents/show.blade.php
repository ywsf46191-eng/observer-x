@extends('layouts.app')

@section('title', 'Incident Details — Observer X')

@section('content')

@php

    // Temporary local demo data
    if (
        app()->environment('local') &&
        !is_object($incident ?? null)
    ) {

        $demoIncidents = require resource_path(
            'views/incidents/demo-incidents.php'
        );

        $incident = $demoIncidents->firstWhere(
            'id',
            (int) request()->route('incident')
        );
    }

    $incidentData = is_object($incident ?? null)
        ? $incident
        : null;

    $isResolved = $incidentData?->resolved_at !== null;

    $duration = $incidentData?->duration_sec;

    $startedAt = $incidentData?->started_at
        ? \Illuminate\Support\Carbon::parse($incidentData->started_at)
        : null;

    $resolvedAt = $incidentData?->resolved_at
        ? \Illuminate\Support\Carbon::parse($incidentData->resolved_at)
        : null;

@endphp

<div class="space-y-6">

    <!-- Breadcrumb -->
    <div class="flex items-center gap-2 text-sm">

        <a href="{{ route('incidents.index') }}"
           class="text-slate-500 transition hover:text-indigo-600">

            Incidents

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
            Incident Details
        </span>

    </div>

    @if ($incidentData)

        <!-- Incident Header -->
        <div class="rounded-2xl border border-slate-200
                    bg-white p-6 shadow-sm">

            <div class="flex flex-col gap-5 lg:flex-row
                        lg:items-center lg:justify-between">

                <div class="flex items-center gap-4">

                    <!-- Incident Icon -->
                    <div @class([
                        'flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl',
                        'bg-emerald-50 text-emerald-600' => $isResolved,
                        'bg-rose-50 text-rose-600' => !$isResolved,
                    ])>

                        <svg class="h-8 w-8"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="1.7">

                            @if ($isResolved)

                                <circle cx="12" cy="12" r="9"/>

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M8 12l3 3 5-6"/>

                            @else

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M12 3L2 21h20L12 3z
                                         M12 9v5M12 17h.01"/>

                            @endif

                        </svg>

                    </div>

                    <!-- Title -->
                    <div>

                        <div class="flex flex-wrap items-center gap-3">

                            <h1 class="text-xl font-bold
                                       tracking-tight text-slate-900
                                       sm:text-2xl">

                                Incident #{{ $incidentData->id }}

                            </h1>

                            <!-- Status -->
                            <span @class([
                                'inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold',
                                'bg-emerald-50 text-emerald-700' => $isResolved,
                                'bg-rose-50 text-rose-600' => !$isResolved,
                            ])>

                                <span @class([
                                    'h-2 w-2 rounded-full bg-current',
                                    'animate-pulse' => !$isResolved,
                                ])></span>

                                {{ $isResolved ? 'Resolved' : 'Ongoing' }}

                            </span>

                        </div>

                        <p class="mt-2 text-sm text-slate-500">

                            {{ $incidentData->monitor_name ?? '—' }}

                        </p>

                    </div>

                </div>

                <!-- View Monitor -->
                @if (isset($incidentData->monitor_id))

                    <a href="{{ route('monitors.show', $incidentData->monitor_id) }}"
                       class="inline-flex h-11 w-fit items-center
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

                            <rect x="3" y="4" width="18"
                                  height="13" rx="2"/>

                            <path d="M8 21h8M12 17v4"/>

                        </svg>

                        View Monitor

                    </a>

                @endif

            </div>

        </div>

        <!-- Incident Status Banner -->
        <div @class([
            'flex items-start gap-4 rounded-2xl border p-5',
            'border-emerald-200 bg-emerald-50' => $isResolved,
            'border-rose-200 bg-rose-50' => !$isResolved,
        ])>

            <svg @class([
                    'h-6 w-6 shrink-0',
                    'text-emerald-600' => $isResolved,
                    'text-rose-600' => !$isResolved,
                 ])
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor"
                 stroke-width="1.8">

                <circle cx="12" cy="12" r="9"/>

                @if ($isResolved)

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M8 12l3 3 5-6"/>

                @else

                    <path stroke-linecap="round"
                          d="M12 7v6M12 17h.01"/>

                @endif

            </svg>

            <div>

                <h3 @class([
                    'text-sm font-semibold',
                    'text-emerald-800' => $isResolved,
                    'text-rose-800' => !$isResolved,
                ])>

                    {{ $isResolved
                        ? 'Service recovered successfully'
                        : 'Service outage detected' }}

                </h3>

                <p @class([
                    'mt-1 text-sm',
                    'text-emerald-700' => $isResolved,
                    'text-rose-700' => !$isResolved,
                ])>

                    {{ $isResolved
                        ? 'This incident has been resolved and the service recovered.'
                        : 'This incident is still active. Waiting for service recovery.' }}

                </p>

            </div>

        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 gap-5 md:grid-cols-3">

            <!-- Started At -->
            <div class="rounded-2xl border border-slate-200
                        bg-white p-6 shadow-sm">

                <div class="flex items-center justify-between">

                    <p class="text-sm font-medium text-slate-500">
                        Started At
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
                                  d="M12 7v5l4 2"/>

                        </svg>

                    </div>

                </div>

                <h2 class="mt-4 text-xl font-bold text-slate-900">

                    {{ $startedAt?->format('d M Y') ?? '—' }}

                </h2>

                <p class="mt-2 text-sm text-slate-500">

                    {{ $startedAt?->format('H:i:s') ?? '—' }}

                </p>

            </div>

            <!-- Resolved At -->
            <div class="rounded-2xl border border-slate-200
                        bg-white p-6 shadow-sm">

                <div class="flex items-center justify-between">

                    <p class="text-sm font-medium text-slate-500">
                        Resolved At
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

                <h2 class="mt-4 text-xl font-bold text-slate-900">

                    {{ $resolvedAt?->format('d M Y') ?? '—' }}

                </h2>

                <p class="mt-2 text-sm text-slate-500">

                    {{ $resolvedAt?->format('H:i:s') ?? 'Not resolved yet' }}

                </p>

            </div>

            <!-- Duration -->
            <div class="rounded-2xl border border-slate-200
                        bg-white p-6 shadow-sm">

                <div class="flex items-center justify-between">

                    <p class="text-sm font-medium text-slate-500">
                        Total Downtime
                    </p>

                    <div class="flex h-10 w-10 items-center
                                justify-center rounded-xl
                                bg-amber-50 text-amber-600">

                        <svg class="h-5 w-5"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="1.8">

                            <circle cx="12" cy="14" r="7"/>

                            <path stroke-linecap="round"
                                  d="M9 3h6M12 3v4M12 14l3-3"/>

                        </svg>

                    </div>

                </div>

                <h2 class="mt-4 text-xl font-bold text-slate-900">

                    @if ($duration !== null)

                        {{ intdiv($duration, 3600) }}h
                        {{ intdiv($duration % 3600, 60) }}m
                        {{ $duration % 60 }}s

                    @elseif (!$isResolved)

                        <span class="text-rose-600">
                            Ongoing
                        </span>

                    @else

                        —

                    @endif

                </h2>

                <p class="mt-2 text-sm text-slate-500">
                    Incident duration
                </p>

            </div>

        </div>

        <!-- Details and Timeline -->
        <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">

            <!-- Incident Information -->
            <div class="rounded-2xl border border-slate-200
                        bg-white p-6 shadow-sm">

                <h2 class="text-base font-semibold text-slate-900">
                    Incident Information
                </h2>

                <div class="mt-6 divide-y divide-slate-100">

                    <!-- Monitor Name -->
                    <div class="flex items-center justify-between
                                gap-4 py-4">

                        <span class="text-sm text-slate-500">
                            Monitor
                        </span>

                        <span class="text-sm font-semibold text-slate-800">

                            {{ $incidentData->monitor_name ?? '—' }}

                        </span>

                    </div>

                    <!-- URL -->
                    <div class="flex items-center justify-between
                                gap-4 py-4">

                        <span class="text-sm text-slate-500">
                            URL
                        </span>

                        <span class="break-all text-right text-sm
                                     font-medium text-indigo-600">

                            {{ $incidentData->monitor_url ?? '—' }}

                        </span>

                    </div>

                    <!-- Cause -->
                    <div class="flex items-center justify-between
                                gap-4 py-4">

                        <span class="text-sm text-slate-500">
                            Root Cause
                        </span>

                        <span class="text-right text-sm font-medium
                                     text-slate-800">

                            {{ $incidentData->cause ?? '—' }}

                        </span>

                    </div>

                    <!-- Incident ID -->
                    <div class="flex items-center justify-between
                                gap-4 py-4">

                        <span class="text-sm text-slate-500">
                            Incident ID
                        </span>

                        <span class="rounded-lg bg-slate-100
                                     px-3 py-1 font-mono text-sm
                                     text-slate-600">

                            #{{ $incidentData->id }}

                        </span>

                    </div>

                </div>

            </div>

            <!-- Incident Timeline -->
            <div class="rounded-2xl border border-slate-200
                        bg-white p-6 shadow-sm">

                <h2 class="text-base font-semibold text-slate-900">
                    Incident Timeline
                </h2>

                <div class="mt-8">

                    <!-- Outage Detected -->
                    <div class="relative flex gap-4 pb-10">

                        <div class="absolute bottom-0 left-5 top-10
                                    w-px bg-slate-200">
                        </div>

                        <div class="relative flex h-10 w-10
                                    shrink-0 items-center
                                    justify-center rounded-full
                                    bg-rose-100 text-rose-600">

                            <svg class="h-5 w-5"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="2">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M12 3L2 21h20L12 3z
                                         M12 9v5M12 17h.01"/>

                            </svg>

                        </div>

                        <div>

                            <h3 class="text-sm font-semibold
                                       text-slate-800">

                                Outage Detected

                            </h3>

                            <p class="mt-1 text-sm text-slate-500">

                                {{ $incidentData->cause ?? '—' }}

                            </p>

                            <p class="mt-2 text-xs text-slate-400">

                                {{ $startedAt?->format('d M Y, H:i:s') ?? '—' }}

                            </p>

                        </div>

                    </div>

                    <!-- Recovery -->
                    <div class="relative flex gap-4">

                        <div @class([
                            'flex h-10 w-10 shrink-0 items-center justify-center rounded-full',
                            'bg-emerald-100 text-emerald-600' => $isResolved,
                            'bg-amber-100 text-amber-600' => !$isResolved,
                        ])>

                            <svg class="h-5 w-5"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="2">

                                <circle cx="12" cy="12" r="9"/>

                                @if ($isResolved)

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M8 12l3 3 5-6"/>

                                @else

                                    <path stroke-linecap="round"
                                          d="M12 7v5l4 2"/>

                                @endif

                            </svg>

                        </div>

                        <div>

                            <h3 class="text-sm font-semibold
                                       text-slate-800">

                                {{ $isResolved
                                    ? 'Service Recovered'
                                    : 'Waiting for Recovery' }}

                            </h3>

                            <p class="mt-1 text-sm text-slate-500">

                                {{ $isResolved
                                    ? 'The service became available again.'
                                    : 'The incident remains open.' }}

                            </p>

                            <p class="mt-2 text-xs text-slate-400">

                                {{ $resolvedAt?->format('d M Y, H:i:s') ?? 'Ongoing' }}

                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    @else

        <!-- Incident Not Found -->
        <div class="rounded-2xl border border-slate-200
                    bg-white px-6 py-16 text-center shadow-sm">

            <h2 class="text-xl font-semibold text-slate-800">
                Incident not found
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                The requested incident is unavailable.
            </p>

        </div>

    @endif

    <!-- Back Button -->
    <div>

        <a href="{{ route('incidents.index') }}"
           class="inline-flex items-center gap-2 rounded-xl
                  border border-slate-200 bg-white px-5 py-3
                  text-sm font-medium text-slate-600
                  transition hover:bg-slate-50">

            <svg class="h-4 w-4"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor"
                 stroke-width="2">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M19 12H5M12 19l-7-7 7-7"/>

            </svg>

            Back to Incidents

        </a>

    </div>

</div>

@endsection
