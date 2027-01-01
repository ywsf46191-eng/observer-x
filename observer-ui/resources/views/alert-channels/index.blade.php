@extends('layouts.app')

@section('title', 'Alert Channels — Observer X')

@section('content')

@php

    $isDemo = app()->environment('local') && !isset($channels);

    if ($isDemo) {
        $channels = require resource_path(
            'views/alert-channels/demo-channels.php'
        );
    }

    $channelList = collect($channels ?? []);

    $totalChannels = $channelList->count();

    $activeChannels = $channelList
        ->where('is_active', true)
        ->count();

    $inactiveChannels = $channelList
        ->where('is_active', false)
        ->count();

@endphp

<div class="space-y-6">

    <!-- Page Header -->
    <div class="flex flex-col gap-4 sm:flex-row
                sm:items-center sm:justify-between">

        <div>

            <h1 class="text-2xl font-bold tracking-tight
                       text-slate-900">

                Alert Channels

            </h1>

            <p class="mt-1 text-sm text-slate-500">

                Manage how your team receives monitoring alerts.

            </p>

        </div>

        <!-- Add Channel -->
        <a href="{{ route('alert-channels.create') }}"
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

            Add Channel

        </a>

    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 gap-5 md:grid-cols-3">

        <!-- Total Channels -->
        <div class="rounded-2xl border border-slate-200
                    bg-white p-6 shadow-sm">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm font-medium text-slate-500">
                        Total Channels
                    </p>

                    <h2 class="mt-3 text-3xl font-bold text-slate-900">
                        {{ $totalChannels }}
                    </h2>

                </div>

                <div class="flex h-12 w-12 items-center
                            justify-center rounded-xl
                            bg-indigo-50 text-indigo-600">

                    <svg class="h-6 w-6"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.8">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M18 8a6 6 0 00-12 0
                                 c0 7-3 7-3 9h18
                                 c0-2-3-2-3-9
                                 M10 21h4"/>

                    </svg>

                </div>

            </div>

        </div>

        <!-- Active Channels -->
        <div class="rounded-2xl border border-slate-200
                    bg-white p-6 shadow-sm">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm font-medium text-slate-500">
                        Active Channels
                    </p>

                    <h2 class="mt-3 text-3xl font-bold text-emerald-600">
                        {{ $activeChannels }}
                    </h2>

                </div>

                <div class="flex h-12 w-12 items-center
                            justify-center rounded-xl
                            bg-emerald-50 text-emerald-600">

                    <svg class="h-6 w-6"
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

        </div>

        <!-- Inactive Channels -->
        <div class="rounded-2xl border border-slate-200
                    bg-white p-6 shadow-sm">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm font-medium text-slate-500">
                        Inactive Channels
                    </p>

                    <h2 class="mt-3 text-3xl font-bold text-amber-600">
                        {{ $inactiveChannels }}
                    </h2>

                </div>

                <div class="flex h-12 w-12 items-center
                            justify-center rounded-xl
                            bg-amber-50 text-amber-600">

                    <svg class="h-6 w-6"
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

        </div>

    </div>

    <!-- Channels Header -->
    <div class="flex items-center justify-between">

        <h2 class="text-lg font-semibold text-slate-900">
            Notification Channels
        </h2>

        <a href="{{ route('alerts.index') }}"
           class="text-sm font-semibold text-indigo-600
                  hover:text-indigo-800">

            Alerts History →

        </a>

    </div>

    <!-- Channel Cards -->
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">

        @forelse ($channelList as $channel)

            <div class="rounded-2xl border border-slate-200
                        bg-white p-6 shadow-sm transition
                        hover:shadow-md">

                <!-- Card Header -->
                <div class="flex items-start justify-between gap-3">

                    <div class="flex min-w-0 items-center gap-4">

                        <!-- Channel Icon -->
                        <div @class([
                            'flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl',
                            'bg-indigo-50 text-indigo-600' => $channel->type === 'email',
                            'bg-sky-50 text-sky-500' => $channel->type === 'telegram',
                            'bg-violet-50 text-violet-600' => $channel->type === 'webhook',
                        ])>

                            @if ($channel->type === 'email')

                                <svg class="h-7 w-7"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="1.7">

                                    <rect x="3" y="5"
                                          width="18" height="14"
                                          rx="2"/>

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M3 6l9 7 9-7"/>

                                </svg>

                            @elseif ($channel->type === 'telegram')

                                <svg class="h-7 w-7"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="1.7">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M22 2L11 13
                                             M22 2l-7 20-4-9-9-4
                                             20-7z"/>

                                </svg>

                            @else

                                <svg class="h-7 w-7"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="1.7">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M8 6l-6 6 6 6
                                             M16 6l6 6-6 6
                                             M14 4l-4 16"/>

                                </svg>

                            @endif

                        </div>

                        <!-- Channel Name -->
                        <div class="min-w-0">

                            <h3 class="break-words text-base
                                       font-semibold text-slate-900">

                                {{ $channel->name ?? ucfirst($channel->type) }}

                            </h3>

                            <p class="mt-1 text-sm capitalize
                                      text-slate-400">

                                {{ $channel->type }}

                            </p>

                        </div>

                    </div>

                    <!-- Status Badge -->
                    <span @class([
                        'inline-flex shrink-0 items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold',
                        'bg-emerald-50 text-emerald-700' => $channel->is_active,
                        'bg-slate-100 text-slate-500' => !$channel->is_active,
                    ])>

                        <span class="h-2 w-2 rounded-full bg-current">
                        </span>

                        {{ $channel->is_active ? 'Active' : 'Inactive' }}

                    </span>

                </div>

                <!-- Channel Details -->
                <div class="mt-6 space-y-4 rounded-xl
                            bg-slate-50 p-4">

                    <!-- Target -->
                    <div class="flex items-start justify-between gap-4">

                        <span class="text-sm text-slate-500">
                            Target
                        </span>

                        <span class="break-all text-right text-sm
                                     font-medium text-slate-700">

                            {{ $isDemo
                                ? $channel->target
                                : ($channel->masked_target ?? '••••••••') }}

                        </span>

                    </div>

                    <!-- Cooldown -->
                    <div class="flex items-center justify-between gap-4">

                        <span class="text-sm text-slate-500">
                            Cooldown
                        </span>

                        <span class="text-sm font-medium text-slate-700">

                            {{ $channel->cooldown_min ?? '—' }} min

                        </span>

                    </div>

                    <!-- Created Date -->
                    <div class="flex items-center justify-between gap-4">

                        <span class="text-sm text-slate-500">
                            Created At
                        </span>

                        <span class="text-sm font-medium text-slate-700">

                            {{ $channel->created_at?->format('d M Y') ?? '—' }}

                        </span>

                    </div>

                </div>

                <!-- Channel Actions -->
                <div class="mt-6 flex flex-wrap items-center
                            justify-between gap-3 border-t
                            border-slate-100 pt-5">

                    <!-- Test Alert -->
                    <button
                        type="button"
                        disabled
                        title="Awaiting backend integration"
                        class="inline-flex cursor-not-allowed
                               items-center gap-2 rounded-xl
                               bg-indigo-50 px-4 py-2.5
                               text-sm font-medium text-indigo-600
                               opacity-70">

                        <svg class="h-4 w-4"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="1.8">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M22 2L11 13
                                     M22 2l-7 20-4-9-9-4
                                     20-7z"/>

                        </svg>

                        Test Alert

                    </button>

                    <div class="flex items-center gap-2">

                        <!-- Edit Channel -->
                        <a href="{{ route('alert-channels.edit', $channel->id) }}"
                           class="inline-flex items-center gap-2
                                  rounded-xl border border-slate-200
                                  px-4 py-2.5 text-sm font-medium
                                  text-slate-600 transition
                                  hover:border-indigo-200
                                  hover:bg-indigo-50
                                  hover:text-indigo-600">

                            <svg class="h-4 w-4"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="1.8">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M4 16l12-12 4 4
                                         -12 12H4v-4z
                                         M14 6l4 4"/>

                            </svg>

                            Edit

                        </a>

                        <!-- Delete Channel -->
                        <button
                            type="button"
                            disabled
                            title="Awaiting backend integration"
                            aria-label="Delete channel"
                            class="inline-flex h-10 w-10
                                   cursor-not-allowed items-center
                                   justify-center rounded-xl
                                   border border-rose-100
                                   bg-rose-50 text-rose-400">

                            <svg class="h-5 w-5"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="1.7">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M3 6h18M9 6V3h6v3
                                         M5 6l1 15h12l1-15
                                         M10 10v7M14 10v7"/>

                            </svg>

                        </button>

                    </div>

                </div>

            </div>

        @empty

            <!-- Empty State -->
            <div class="col-span-full rounded-2xl border
                        border-slate-200 bg-white
                        px-6 py-16 text-center shadow-sm">

                <div class="mx-auto mb-5 flex h-16 w-16
                            items-center justify-center
                            rounded-2xl bg-indigo-50 text-indigo-500">

                    <svg class="h-8 w-8"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.7">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M18 8a6 6 0 00-12 0
                                 c0 7-3 7-3 9h18
                                 c0-2-3-2-3-9
                                 M10 21h4"/>

                    </svg>

                </div>

                <h3 class="text-lg font-semibold text-slate-800">
                    No alert channels yet
                </h3>

                <p class="mt-2 text-sm text-slate-400">
                    Add a channel to receive monitoring notifications.
                </p>

                <a href="{{ route('alert-channels.create') }}"
                   class="mt-6 inline-flex rounded-xl
                          bg-brand-500 px-5 py-3
                          text-sm font-semibold text-white
                          transition hover:bg-brand-600">

                    Add Your First Channel

                </a>

            </div>

        @endforelse

    </div>

</div>

@endsection