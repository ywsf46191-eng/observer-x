@extends('layouts.app')

@section('title', 'Edit Monitor — Observer X')

@section('content')

<div class="space-y-6">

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
            Edit Monitor
        </span>

    </div>

    <!-- Page Header -->
    <div>

        <h1 class="text-2xl font-bold tracking-tight text-slate-900">
            Edit Monitor
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Update your monitor settings and configuration.
        </p>

    </div>

    <!-- Shared Monitor Form -->
    @include('monitors.form', [
        'mode' => 'edit'
    ])

</div>

@endsection