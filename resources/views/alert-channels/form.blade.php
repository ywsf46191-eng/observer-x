@php

    $isEdit = ($mode ?? 'create') === 'edit';

    $isDemo = app()->environment('local')
        && $isEdit
        && !is_object($alertChannel ?? null);

    if ($isDemo) {

        $demoChannels = require resource_path(
            'views/alert-channels/demo-channels.php'
        );

        $alertChannel = $demoChannels->firstWhere(
            'id',
            (int) request()->route('alertChannel')
        );
    }

    $channelData = is_object($alertChannel ?? null)
        ? $alertChannel
        : null;

    $initialType = old('type', $channelData?->type ?? 'email');

    $initialActive = (bool) old(
        'is_active',
        $channelData?->is_active ?? true
    );

    $initialTarget = $isDemo
        ? ($channelData?->target ?? '')
        : '';

@endphp

<form
    method="POST"
    @submit.prevent
    x-data="{
        type: @js($initialType),
        active: @js($initialActive),
        target: @js($initialTarget)
    }"
    class="grid grid-cols-1 items-start gap-6 xl:grid-cols-3"
>

    @csrf

    <!-- Main Form -->
    <div class="space-y-6 xl:col-span-2">

        <!-- Channel Type -->
        <div class="rounded-2xl border border-slate-200
                    bg-white p-6 shadow-sm">

            <h2 class="text-base font-semibold text-slate-900">
                Channel Type
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Choose how you want to receive notifications.
            </p>

            <input type="hidden" name="type" :value="type">

            <!-- Channel Options -->
            <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-3">

                <!-- Email -->
                <button
                    type="button"
                    @click="if (type !== 'email') {
                        type = 'email';
                        target = '';
                    }"
                    :aria-pressed="type === 'email'"
                    :class="type === 'email'
                        ? 'border-indigo-500 bg-indigo-50 ring-2 ring-indigo-100'
                        : 'border-slate-200 bg-white hover:border-indigo-300'"
                    class="flex flex-col items-center rounded-2xl
                           border-2 p-5 transition-all">

                    <div class="flex h-14 w-14 items-center
                                justify-center rounded-2xl
                                bg-indigo-100 text-indigo-600">

                        <svg class="h-7 w-7"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="1.7">

                            <rect x="3" y="5" width="18"
                                  height="14" rx="2"/>

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M3 6l9 7 9-7"/>

                        </svg>

                    </div>

                    <span class="mt-3 text-sm font-semibold
                                 text-slate-800">
                        Email
                    </span>

                    <span class="mt-1 text-xs text-slate-400">
                        Email notifications
                    </span>

                </button>

                <!-- Telegram -->
                <button
                    type="button"
                    @click="if (type !== 'telegram') {
                        type = 'telegram';
                        target = '';
                    }"
                    :aria-pressed="type === 'telegram'"
                    :class="type === 'telegram'
                        ? 'border-sky-500 bg-sky-50 ring-2 ring-sky-100'
                        : 'border-slate-200 bg-white hover:border-sky-300'"
                    class="flex flex-col items-center rounded-2xl
                           border-2 p-5 transition-all">

                    <div class="flex h-14 w-14 items-center
                                justify-center rounded-2xl
                                bg-sky-100 text-sky-600">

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

                    </div>

                    <span class="mt-3 text-sm font-semibold
                                 text-slate-800">
                        Telegram
                    </span>

                    <span class="mt-1 text-xs text-slate-400">
                        Bot notifications
                    </span>

                </button>

                <!-- Webhook -->
                <button
                    type="button"
                    @click="if (type !== 'webhook') {
                        type = 'webhook';
                        target = '';
                    }"
                    :aria-pressed="type === 'webhook'"
                    :class="type === 'webhook'
                        ? 'border-violet-500 bg-violet-50 ring-2 ring-violet-100'
                        : 'border-slate-200 bg-white hover:border-violet-300'"
                    class="flex flex-col items-center rounded-2xl
                           border-2 p-5 transition-all">

                    <div class="flex h-14 w-14 items-center
                                justify-center rounded-2xl
                                bg-violet-100 text-violet-600">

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

                    </div>

                    <span class="mt-3 text-sm font-semibold
                                 text-slate-800">
                        Webhook
                    </span>

                    <span class="mt-1 text-xs text-slate-400">
                        HTTP notifications
                    </span>

                </button>

            </div>

            @error('type')
                <p class="mt-2 text-xs text-rose-600">
                    {{ $message }}
                </p>
            @enderror

        </div>

        <!-- Channel Configuration -->
        <div class="rounded-2xl border border-slate-200
                    bg-white shadow-sm">

            <div class="border-b border-slate-100 px-6 py-5">

                <h2 class="text-base font-semibold text-slate-900">
                    Channel Configuration
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Configure your notification destination.
                </p>

            </div>

            <div class="space-y-6 p-6">

                <!-- Dynamic Target Field -->
                <div>

                    <label for="target"
                           class="mb-2 block text-sm font-medium
                                  text-slate-700">

                        <span
                            x-text="{
                                email: 'Email Address',
                                telegram: 'Telegram Chat ID',
                                webhook: 'Webhook URL'
                            }[type]">
                        </span>

                        <span class="text-rose-500">*</span>

                    </label>

                    <input
                        id="target"
                        name="target"
                        x-model="target"
                        required
                        autocomplete="off"
                        :type="{
                            email: 'email',
                            telegram: 'text',
                            webhook: 'url'
                        }[type]"
                        :placeholder="{
                            email: 'admin@example.com',
                            telegram: 'Enter your Telegram Chat ID',
                            webhook: 'https://example.com/webhook'
                        }[type]"
                        class="h-12 w-full rounded-xl border
                               border-slate-200 bg-white px-4
                               text-sm text-slate-700
                               outline-none transition
                               placeholder:text-slate-400
                               focus:border-indigo-400
                               focus:ring-4 focus:ring-indigo-500/10">

                    <!-- Email Help -->
                    <p
                        x-show="type === 'email'"
                        x-cloak
                        class="mt-2 text-xs text-slate-400">

                        Enter the email address that will receive alerts.

                    </p>

                    <!-- Telegram Help -->
                    <p
                        x-show="type === 'telegram'"
                        x-cloak
                        class="mt-2 text-xs text-slate-400">

                        Enter the destination chat ID or channel username.

                    </p>

                    <!-- Webhook Help -->
                    <p
                        x-show="type === 'webhook'"
                        x-cloak
                        class="mt-2 text-xs text-slate-400">

                        Enter the HTTPS endpoint for receiving notifications.

                    </p>

                    @error('target')
                        <p class="mt-2 text-xs text-rose-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                <!-- Cooldown -->
                <div>

                    <label for="cooldown_min"
                           class="mb-2 block text-sm font-medium
                                  text-slate-700">

                        Cooldown Period

                        <span class="text-rose-500">*</span>

                    </label>

                    <div class="relative">

                        <input
                            id="cooldown_min"
                            type="number"
                            name="cooldown_min"
                            min="0"
                            step="1"
                            required
                            value="{{ old('cooldown_min', $channelData?->cooldown_min ?? 5) }}"
                            class="h-12 w-full rounded-xl border
                                   border-slate-200 bg-white
                                   pl-4 pr-24 text-sm text-slate-700
                                   outline-none transition
                                   focus:border-indigo-400
                                   focus:ring-4 focus:ring-indigo-500/10">

                        <span class="pointer-events-none absolute
                                     right-8 top-1/2 -translate-y-1/2
                                     text-sm text-slate-400">

                            Minutes

                        </span>

                    </div>

                    <p class="mt-2 text-xs leading-5 text-slate-400">

                        Minimum waiting time between repeated alerts
                        for the same incident.

                    </p>

                    @error('cooldown_min')
                        <p class="mt-2 text-xs text-rose-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

            </div>

        </div>

        <!-- Form Actions -->
        <div class="flex flex-wrap items-center justify-end gap-3">

            <a href="{{ route('alert-channels.index') }}"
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

                {{ $isEdit ? 'Save Changes' : 'Create Channel' }}

            </button>

        </div>

    </div>

    <!-- Right Section -->
    <div class="space-y-6">

        <!-- Channel Status -->
        <div class="rounded-2xl border border-slate-200
                    bg-white p-6 shadow-sm">

            <h3 class="text-base font-semibold text-slate-900">
                Channel Status
            </h3>

            <p class="mt-2 text-sm leading-6 text-slate-500">
                Enable or disable notifications for this channel.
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
                        x-text="active ? 'Active' : 'Inactive'">
                    </span>

                </div>

                <button
                    type="button"
                    role="switch"
                    aria-label="Enable alert channel"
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

        <!-- Notification Types -->
        <div class="rounded-2xl border border-slate-200
                    bg-white p-6 shadow-sm">

            <h3 class="text-base font-semibold text-slate-900">
                Notification Events
            </h3>

            <p class="mt-2 text-sm text-slate-500">
                Active channels receive alerts for these events.
            </p>

            <div class="mt-5 space-y-5">

                <!-- Down -->
                <div class="flex items-center gap-3">

                    <div class="flex h-10 w-10 shrink-0
                                items-center justify-center
                                rounded-xl bg-rose-50">

                        <span class="h-3 w-3 rounded-full bg-rose-500">
                        </span>

                    </div>

                    <div>

                        <p class="text-sm font-semibold text-slate-800">
                            Service Down
                        </p>

                        <p class="mt-1 text-xs text-slate-400">
                            When a service becomes unavailable.
                        </p>

                    </div>

                </div>

                <!-- Recovery -->
                <div class="flex items-center gap-3">

                    <div class="flex h-10 w-10 shrink-0
                                items-center justify-center
                                rounded-xl bg-emerald-50">

                        <span class="h-3 w-3 rounded-full bg-emerald-500">
                        </span>

                    </div>

                    <div>

                        <p class="text-sm font-semibold text-slate-800">
                            Service Recovery
                        </p>

                        <p class="mt-1 text-xs text-slate-400">
                            When a service comes back online.
                        </p>

                    </div>

                </div>

                <!-- SSL -->
                <div class="flex items-center gap-3">

                    <div class="flex h-10 w-10 shrink-0
                                items-center justify-center
                                rounded-xl bg-amber-50">

                        <span class="h-3 w-3 rounded-full bg-amber-500">
                        </span>

                    </div>

                    <div>

                        <p class="text-sm font-semibold text-slate-800">
                            SSL Expiration
                        </p>

                        <p class="mt-1 text-xs text-slate-400">
                            When 14 days or fewer remain.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</form>