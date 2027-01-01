@extends('layouts.app')

@section('title', 'Alerts History — Observer X')

@section('content')

@php

    if (app()->environment('local') && !isset($alerts)) {

        $alerts = require resource_path(
            'views/alerts/demo-alerts.php'
        );
    }

    $alertList = collect($alerts ?? []);

    $totalAlerts = $alertList->count();

    $sentAlerts = $alertList
        ->where('status', 'sent')
        ->count();

    $failedAlerts = $alertList
        ->where('status', 'failed')
        ->count();

    $successRate = $totalAlerts > 0
        ? round(($sentAlerts / $totalAlerts) * 100, 1)
        : null;

    $alertRows = $alertList->map(function ($alert) {

        return [

            'id' => $alert->id,

            'monitor' => $alert->monitor_name ?? '—',

            'channel' => $alert->channel ?? '—',

            'type' => $alert->type,

            'status' => $alert->status,

            'message' => $alert->message ?? '—',

            'date' => $alert->sent_at
                ? \Illuminate\Support\Carbon::parse($alert->sent_at)
                    ->format('d M Y')
                : '—',

            'time' => $alert->sent_at
                ? \Illuminate\Support\Carbon::parse($alert->sent_at)
                    ->format('H:i:s')
                : '—',

            'monitor_url' => $alert->monitor_id
                ? route('monitors.show', $alert->monitor_id)
                : null,
        ];

    })->values();

@endphp

<div
    x-data="{

        search: '',
        status: 'all',
        type: 'all',
        channel: 'all',

        alerts: @js($alertRows),

        get filteredAlerts() {

            const query = this.search.trim().toLowerCase();

            return this.alerts.filter(alert => {

                const matchesSearch =
                    alert.monitor.toLowerCase().includes(query) ||
                    alert.message.toLowerCase().includes(query);

                const matchesStatus =
                    this.status === 'all' ||
                    alert.status === this.status;

                const matchesType =
                    this.type === 'all' ||
                    alert.type === this.type;

                const matchesChannel =
                    this.channel === 'all' ||
                    alert.channel.toLowerCase() === this.channel;

                return matchesSearch &&
                       matchesStatus &&
                       matchesType &&
                       matchesChannel;
            });
        },

        resetFilters() {
            this.search = '';
            this.status = 'all';
            this.type = 'all';
            this.channel = 'all';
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

                Alerts History

            </h1>

            <p class="mt-1 text-sm text-slate-500">

                Review notifications and delivery status
                across all channels.

            </p>

        </div>

        <a href="{{ route('alert-channels.index') }}"
           class="inline-flex w-fit items-center gap-2
                  rounded-xl bg-brand-500 px-5 py-3
                  text-sm font-semibold text-white
                  shadow-md shadow-indigo-500/20
                  transition hover:bg-brand-600">

            <svg class="h-5 w-5"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor"
                 stroke-width="1.8">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M4 6h16M4 12h16M4 18h16
                         M8 3v6M16 9v6M10 15v6"/>

            </svg>

            Manage Channels

        </a>

    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

        <!-- Total Alerts -->
        <div class="rounded-2xl border border-slate-200
                    bg-white p-5 shadow-sm">

            <div class="flex items-center justify-between">

                <p class="text-sm font-medium text-slate-500">
                    Total Alerts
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
                              d="M18 8a6 6 0 00-12 0
                                 c0 7-3 7-3 9h18
                                 c0-2-3-2-3-9M10 21h4"/>

                    </svg>

                </div>

            </div>

            <h2 class="mt-3 text-3xl font-bold text-slate-900">
                {{ $totalAlerts }}
            </h2>

            <p class="mt-3 text-xs text-slate-400">
                All notification attempts
            </p>

        </div>

        <!-- Sent -->
        <div class="rounded-2xl border border-slate-200
                    bg-white p-5 shadow-sm">

            <div class="flex items-center justify-between">

                <p class="text-sm font-medium text-slate-500">
                    Sent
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
                {{ $sentAlerts }}
            </h2>

            <p class="mt-3 text-xs text-slate-400">
                Successfully sent
            </p>

        </div>

        <!-- Failed -->
        <div class="rounded-2xl border border-slate-200
                    bg-white p-5 shadow-sm">

            <div class="flex items-center justify-between">

                <p class="text-sm font-medium text-slate-500">
                    Failed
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
                              d="M9 9l6 6M15 9l-6 6"/>

                    </svg>

                </div>

            </div>

            <h2 class="mt-3 text-3xl font-bold text-rose-600">
                {{ $failedAlerts }}
            </h2>

            <p class="mt-3 text-xs text-slate-400">
                Failed delivery attempts
            </p>

        </div>

        <!-- Success Rate -->
        <div class="rounded-2xl border border-slate-200
                    bg-white p-5 shadow-sm">

            <div class="flex items-center justify-between">

                <p class="text-sm font-medium text-slate-500">
                    Success Rate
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
                              d="M3 3v18h18M7 14l4-4
                                 4 4 6-7"/>

                    </svg>

                </div>

            </div>

            <h2 class="mt-3 text-3xl font-bold text-slate-900">

                {{ $successRate !== null
                    ? $successRate . '%'
                    : '—' }}

            </h2>

            <div class="mt-4 h-2 overflow-hidden rounded-full
                        bg-slate-100">

                <div class="h-full rounded-full bg-brand-500"
                     style="width: {{ $successRate ?? 0 }}%">
                </div>

            </div>

        </div>

    </div>

    <!-- Alerts Table Container -->
    <div class="overflow-hidden rounded-2xl border
                border-slate-200 bg-white shadow-sm">

        <!-- Filters -->
        <div class="flex flex-wrap items-center gap-3
                    border-b border-slate-100 p-5">

            <!-- Search -->
            <div class="relative min-w-52 flex-1">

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
                    placeholder="Search alerts..."
                    aria-label="Search alerts"
                    class="h-11 w-full rounded-xl border
                           border-slate-200 bg-white
                           pl-12 pr-4 text-sm text-slate-700
                           outline-none transition
                           placeholder:text-slate-400
                           focus:border-indigo-400
                           focus:ring-4 focus:ring-indigo-500/10">

            </div>

            <!-- Type Filter -->
            <select
                x-model="type"
                aria-label="Alert type"
                class="h-11 rounded-xl border border-slate-200
                       bg-white px-4 text-sm text-slate-600
                       outline-none focus:border-indigo-400">

                <option value="all">All Types</option>
                <option value="down">Down</option>
                <option value="recovery">Recovery</option>
                <option value="ssl">SSL</option>
                <option value="test">Test</option>

            </select>

            <!-- Channel Filter -->
            <select
                x-model="channel"
                aria-label="Alert channel"
                class="h-11 rounded-xl border border-slate-200
                       bg-white px-4 text-sm text-slate-600
                       outline-none focus:border-indigo-400">

                <option value="all">All Channels</option>
                <option value="email">Email</option>
                <option value="telegram">Telegram</option>
                <option value="webhook">Webhook</option>

            </select>

            <!-- Status Filter -->
            <select
                x-model="status"
                aria-label="Delivery status"
                class="h-11 rounded-xl border border-slate-200
                       bg-white px-4 text-sm text-slate-600
                       outline-none focus:border-indigo-400">

                <option value="all">All Statuses</option>
                <option value="sent">Sent</option>
                <option value="failed">Failed</option>

            </select>

            <!-- Reset -->
            <button
                type="button"
                @click="resetFilters()"
                title="Reset Filters"
                aria-label="Reset filters"
                class="flex h-11 w-11 items-center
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

        <!-- Table -->
        <div class="overflow-x-auto">

            <table class="w-full min-w-[950px] text-left">

                <thead>

                    <tr class="border-b border-slate-100 bg-slate-50">

                        @foreach ([
                            'Alert Type',
                            'Monitor',
                            'Channel',
                            'Message',
                            'Status',
                            'Sent At'
                        ] as $heading)

                            <th class="px-5 py-4 text-xs
                                       font-semibold text-slate-500">

                                {{ $heading }}

                            </th>

                        @endforeach

                    </tr>

                </thead>

                <tbody class="divide-y divide-slate-100">

                    <template x-for="alert in filteredAlerts"
                              :key="alert.id">

                        <tr class="transition hover:bg-slate-50">

                            <!-- Alert Type -->
                            <td class="px-5 py-5">

                                <span
                                    class="inline-flex items-center gap-2
                                           rounded-full px-3 py-1.5
                                           text-xs font-semibold"

                                    :class="{
                                        'bg-rose-50 text-rose-600':
                                            alert.type === 'down',

                                        'bg-emerald-50 text-emerald-700':
                                            alert.type === 'recovery',

                                        'bg-amber-50 text-amber-700':
                                            alert.type === 'ssl',

                                        'bg-blue-50 text-blue-600':
                                            alert.type === 'test'
                                    }">

                                    <span class="h-2 w-2 rounded-full
                                                 bg-current">
                                    </span>

                                    <span
                                        x-text="alert.type === 'ssl'
                                            ? 'SSL'
                                            : alert.type.charAt(0).toUpperCase()
                                                + alert.type.slice(1)">
                                    </span>

                                </span>

                            </td>

                            <!-- Monitor -->
                            <td class="px-5 py-5">

                                <a
                                    x-show="alert.monitor_url"
                                    :href="alert.monitor_url"
                                    x-text="alert.monitor"
                                    class="text-sm font-semibold
                                           text-slate-800
                                           hover:text-indigo-600">
                                </a>

                                <span
                                    x-show="!alert.monitor_url"
                                    class="text-slate-400">
                                    —
                                </span>

                            </td>

                            <!-- Channel -->
                            <td class="px-5 py-5">

                                <span
                                    x-text="alert.channel"
                                    class="rounded-lg bg-slate-100
                                           px-3 py-1.5 text-xs
                                           font-medium text-slate-600">
                                </span>

                            </td>

                            <!-- Message -->
                            <td class="px-5 py-5">

                                <p
                                    x-text="alert.message"
                                    class="max-w-64 break-words
                                           text-sm leading-6
                                           text-slate-600">
                                </p>

                            </td>

                            <!-- Status -->
                            <td class="px-5 py-5">

                                <span
                                    class="inline-flex items-center
                                           gap-1.5 text-sm
                                           font-medium capitalize"

                                    :class="alert.status === 'sent'
                                        ? 'text-emerald-600'
                                        : 'text-rose-600'">

                                    <svg class="h-4 w-4"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor"
                                         stroke-width="2">

                                        <circle cx="12" cy="12" r="9"/>

                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            :d="alert.status === 'sent'
                                                ? 'M8 12l3 3 5-6'
                                                : 'M9 9l6 6M15 9l-6 6'"/>

                                    </svg>

                                    <span x-text="alert.status"></span>

                                </span>

                            </td>

                            <!-- Sent At -->
                            <td class="px-5 py-5">

                                <p
                                    x-text="alert.date"
                                    class="whitespace-nowrap text-sm
                                           font-medium text-slate-700">
                                </p>

                                <p
                                    x-text="alert.time"
                                    class="mt-1 text-xs text-slate-400">
                                </p>

                            </td>

                        </tr>

                    </template>

                    <!-- Empty State -->
                    <tr x-show="filteredAlerts.length === 0" x-cloak>

                        <td colspan="6" class="px-6 py-16 text-center">

                            <div class="mx-auto mb-4 flex h-16 w-16
                                        items-center justify-center
                                        rounded-2xl bg-indigo-50
                                        text-indigo-500">

                                <svg class="h-8 w-8"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="1.6">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M18 8a6 6 0 00-12 0
                                             c0 7-3 7-3 9h18
                                             c0-2-3-2-3-9M10 21h4"/>

                                </svg>

                            </div>

                            <h3 class="text-base font-semibold
                                       text-slate-800">

                                No alerts found

                            </h3>

                            <p class="mt-2 text-sm text-slate-400">

                                No notifications match your current filters.

                            </p>

                            <button
                                type="button"
                                @click="resetFilters()"
                                class="mt-4 text-sm font-semibold
                                       text-indigo-600 hover:underline">

                                Clear Filters

                            </button>

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

        <!-- Footer -->
        <div class="border-t border-slate-100 px-6 py-4">

            <p class="text-sm text-slate-500">

                Showing

                <span class="font-semibold text-slate-700"
                      x-text="filteredAlerts.length">
                </span>

                of

                <span class="font-semibold text-slate-700"
                      x-text="alerts.length">
                </span>

                alerts

            </p>

        </div>

    </div>

</div>

@endsection