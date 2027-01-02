@extends('layouts.app')

@section('title', 'Edit Alert Channel — Observer X')

@section('content')

<div class="space-y-6">

    <!-- Breadcrumb -->
    <div class="flex items-center gap-2 text-sm">

        <a href="{{ route('alert-channels.index') }}"
           class="text-slate-500 transition hover:text-indigo-600">

            Alert Channels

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
            Edit Channel
        </span>

    </div>

    <!-- Page Header -->
    <div>

        <h1 class="text-2xl font-bold tracking-tight text-slate-900">
            Edit Alert Channel
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Update your notification channel settings.
        </p>

    </div>

    <!-- Shared Form -->
    @include('alert-channels.form', [
        'mode' => 'edit'
    ])

</div>

@endsection