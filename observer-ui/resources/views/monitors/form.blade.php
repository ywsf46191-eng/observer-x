@php
    // Temporary local demo data
    if (
        app()->environment('local') &&
        ($mode ?? 'create') === 'edit' &&
        !is_object($monitor ?? null)
    ) {

        $demoMonitors = require resource_path('views/monitors/demo-data.php');

        $monitor = $demoMonitors->firstWhere(
            'id',
            (int) request()->route('monitor')
        );
    }

    $isEdit = ($mode ?? 'create') === 'edit';
    $monitorData = is_object($monitor ?? null) ? $monitor : null;
    $initialActive = (bool) old('is_active', $monitorData?->is_active ?? true);
@endphp

<form
    x-data="{ active: @js($initialActive) }"
    @submit.prevent
    method="POST"
    class="grid grid-cols-1 items-start gap-6 xl:grid-cols-3"
>

    @csrf

    <!-- Main Form -->
    <div class="space-y-6 xl:col-span-2">

        <!-- Monitor Information -->
        <div class="overflow-hidden rounded-2xl border
                    border-slate-200 bg-white shadow-sm">

            <!-- Card Header -->
            <div class="flex items-center gap-3 border-b
                        border-slate-100 px-6 py-5">

                <div class="flex h-11 w-11 items-center
                            justify-center rounded-xl
                            bg-indigo-50 text-indigo-600">

                    <svg class="h-6 w-6"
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

                    <h2 class="text-base font-semibold text-slate-900">
                        Monitor Information
                    </h2>

                    <p class="mt-1 text-xs text-slate-500">
                        Enter the details of the service you want to monitor.
                    </p>

                </div>

            </div>

            <!-- Form Fields -->
            <div class="space-y-6 p-6">

                <!-- Monitor Name -->
                <div>

                    <label for="name"
                           class="mb-2 block text-sm font-medium
                                  text-slate-700">

                        Monitor Name

                        <span class="text-rose-500">*</span>

                    </label>

                    <input
                        id="name"
                        type="text"
                        name="name"
                        required
                        value="{{ old('name', $monitorData?->name) }}"
                        placeholder="e.g. Main Website"
                        class="h-12 w-full rounded-xl border
                               border-slate-200 bg-white px-4
                               text-sm text-slate-700
                               outline-none transition
                               placeholder:text-slate-400
                               focus:border-indigo-400
                               focus:ring-4 focus:ring-indigo-500/10">

                    @error('name')
                        <p class="mt-2 text-xs text-rose-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                <!-- Website URL -->
                <div>

                    <label for="url"
                           class="mb-2 block text-sm font-medium
                                  text-slate-700">

                        Website URL

                        <span class="text-rose-500">*</span>

                    </label>

                    <div class="relative">

                        <svg class="absolute left-4 top-1/2 h-5 w-5
                                    -translate-y-1/2 text-slate-400"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="1.7">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M10 13a5 5 0 007.54.54l3-3
                                     a5 5 0 00-7.07-7.07l-1.72 1.71
                                     M14 11a5 5 0 00-7.54-.54l-3 3
                                     a5 5 0 007.07 7.07l1.71-1.71"/>

                        </svg>

                        <input
                            id="url"
                            type="url"
                            name="url"
                            required
                            pattern="https?://.+"
                            value="{{ old('url', $monitorData?->url) }}"
                            placeholder="https://example.com"
                            class="h-12 w-full rounded-xl border
                                   border-slate-200 bg-white
                                   pl-12 pr-4 text-sm text-slate-700
                                   outline-none transition
                                   placeholder:text-slate-400
                                   focus:border-indigo-400
                                   focus:ring-4 focus:ring-indigo-500/10">

                    </div>

                    <p class="mt-2 text-xs text-slate-400">
                        Enter a complete URL starting with HTTP or HTTPS.
                    </p>

                    @error('url')
                        <p class="mt-2 text-xs text-rose-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                <!-- Check Interval -->
                <div>

                    <label for="interval_sec"
                           class="mb-2 block text-sm font-medium
                                  text-slate-700">

                        Check Interval

                        <span class="text-rose-500">*</span>

                    </label>

                    <select
                        id="interval_sec"
                        name="interval_sec"
                        required
                        class="h-12 w-full rounded-xl border
                               border-slate-200 bg-white px-4
                               text-sm text-slate-700
                               outline-none transition
                               focus:border-indigo-400
                               focus:ring-4 focus:ring-indigo-500/10">

                        <option value="">
                            Select check interval
                        </option>

                        @foreach ([
                            60 => 'Every 1 minute',
                            180 => 'Every 3 minutes',
                            300 => 'Every 5 minutes',
                            600 => 'Every 10 minutes',
                            900 => 'Every 15 minutes',
                            1800 => 'Every 30 minutes',
                            3600 => 'Every 1 hour'
                        ] as $seconds => $label)

                            <option
                                value="{{ $seconds }}"
                                @selected(old('interval_sec', $monitorData?->interval_sec) == $seconds)>

                                {{ $label }}

                            </option>

                        @endforeach

                    </select>

                    <p class="mt-2 text-xs text-slate-400">
                        Minimum check interval is 60 seconds.
                    </p>

                    @error('interval_sec')
                        <p class="mt-2 text-xs text-rose-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                <!-- Keyword -->
                <div>

                    <div class="mb-2 flex items-center justify-between">

                        <label for="keyword"
                               class="text-sm font-medium text-slate-700">

                            Keyword Monitoring

                        </label>

                        <span class="rounded-full bg-slate-100
                                     px-2.5 py-1 text-xs
                                     text-slate-500">

                            Optional

                        </span>

                    </div>

                    <input
                        id="keyword"
                        type="text"
                        name="keyword"
                        value="{{ old('keyword', $monitorData?->keyword) }}"
                        placeholder="Enter a keyword to check"
                        class="h-12 w-full rounded-xl border
                               border-slate-200 bg-white px-4
                               text-sm text-slate-700
                               outline-none transition
                               placeholder:text-slate-400
                               focus:border-indigo-400
                               focus:ring-4 focus:ring-indigo-500/10">

                    <p class="mt-2 text-xs leading-5 text-slate-400">
                        Check whether a specific keyword exists in the
                        response body.
                    </p>

                    @error('keyword')
                        <p class="mt-2 text-xs text-rose-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

            </div>

        </div>

        <!-- Form Actions -->
        <div class="flex flex-wrap items-center justify-end gap-3">

            <a href="{{ route('monitors.index') }}"
               class="inline-flex h-11 items-center justify-center
                      rounded-xl border border-slate-200
                      bg-white px-6 text-sm font-medium
                      text-slate-600 transition hover:bg-slate-50">

                Cancel

            </a>

            <button
                type="submit"
                disabled
                title="Awaiting backend integration"
                class="inline-flex h-11 cursor-not-allowed
                       items-center justify-center gap-2
                       rounded-xl bg-brand-500 px-6
                       text-sm font-semibold text-white
                       opacity-70">

                <svg class="h-5 w-5"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="2">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M5 12l4 4L19 6"/>

                </svg>

                {{ $isEdit ? 'Save Changes' : 'Create Monitor' }}

            </button>

        </div>

    </div>

    <!-- Right Section -->
    <div class="space-y-6">

        <!-- Monitor Status -->
        <div class="rounded-2xl border border-slate-200
                    bg-white p-6 shadow-sm">

            <h3 class="text-base font-semibold text-slate-900">
                Monitor Status
            </h3>

            <p class="mt-2 text-sm leading-6 text-slate-500">
                Enable or pause monitoring for this service.
            </p>

            <div class="mt-5 flex items-center justify-between
                        rounded-xl bg-slate-50 p-4">

                <div class="flex items-center gap-2">

                    <span
                        class="h-2.5 w-2.5 rounded-full"
                        :class="active
                            ? 'bg-emerald-500'
                            : 'bg-slate-400'">
                    </span>

                    <span
                        class="text-sm font-medium"
                        :class="active
                            ? 'text-emerald-700'
                            : 'text-slate-500'"
                        x-text="active ? 'Active' : 'Paused'">
                    </span>

                </div>

                <!-- Toggle -->
                <button
                    type="button"
                    role="switch"
                    aria-label="Enable monitoring"
                    :aria-checked="active"
                    @click="active = !active"
                    :class="active
                        ? 'bg-brand-500'
                        : 'bg-slate-300'"
                    class="relative inline-flex h-6 w-11
                           shrink-0 items-center rounded-full
                           transition-colors">

                    <span
                        :class="active
                            ? 'translate-x-6'
                            : 'translate-x-1'"
                        class="inline-block h-4 w-4
                               rounded-full bg-white
                               shadow-sm transition-transform">
                    </span>

                </button>

                <input type="hidden"
                       name="is_active"
                       :value="active ? 1 : 0">

            </div>

        </div>

        <!-- Monitoring Information -->
        <div class="rounded-2xl border border-indigo-100
                    bg-indigo-50/70 p-6">

            <div class="flex items-center gap-3">

                <svg class="h-6 w-6 text-indigo-600"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="1.8">

                    <circle cx="12" cy="12" r="9"/>

                    <path stroke-linecap="round"
                          d="M12 11v5M12 8h.01"/>

                </svg>

                <h3 class="font-semibold text-indigo-900">
                    How monitoring works
                </h3>

            </div>

            <ul class="mt-5 space-y-4 text-sm leading-6
                       text-indigo-800">

                <li class="flex gap-3">
                    <span>✓</span>
                    Periodic HTTP and HTTPS availability checks.
                </li>

                <li class="flex gap-3">
                    <span>✓</span>
                    Response time and uptime tracking.
                </li>

                <li class="flex gap-3">
                    <span>✓</span>
                    Automatic incident detection and recovery.
                </li>

                <li class="flex gap-3">
                    <span>✓</span>
                    SSL expiry warnings within 14 days.
                </li>

            </ul>

        </div>

    </div>

</form>