<div class="flex min-h-full flex-col px-4 py-6">

    <!-- Logo -->
    <div class="mb-8 flex items-center gap-3 px-3">
        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-3">

            <div class="flex h-11 w-11 items-center justify-center
                        rounded-xl bg-gradient-to-br
                        from-indigo-500 to-blue-600
                        shadow-lg shadow-indigo-500/30">

                <svg class="h-7 w-7 text-white"
                     fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M3 12h5l3-6 3 12 3-6h4"/>
                </svg>

            </div>

            <div>
                <h1 class="text-xl font-bold tracking-tight text-white">
                    Observer <span class="text-indigo-400">X</span>
                </h1>

                <p class="text-[10px] text-slate-400">
                    Real-Time Monitoring
                </p>
            </div>
        </a>

        <button @click="sidebarOpen = false"
                aria-label="Close sidebar"
                class="ml-auto text-slate-400 lg:hidden">
            ✕
        </button>
    </div>

    <!-- Workspace -->
    <div class="mb-8 flex items-center gap-3 rounded-xl
                border border-white/10 bg-white/5 p-3">

        <div class="flex h-10 w-10 items-center justify-center
                    rounded-lg bg-indigo-500/20
                    font-semibold text-indigo-300">
            OX
        </div>

        <div>
            <p class="text-xs text-slate-400">Workspace</p>
            <p class="text-sm font-semibold text-white">
                Observer X
            </p>
        </div>
    </div>

    <!-- Navigation -->
    @php
        $groups = [
            'Main Menu' => [
                [
                    'name' => 'Dashboard',
                    'route' => 'dashboard',
                    'active' => 'dashboard',
                    'icon' => 'M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z',
                ],
                [
                    'name' => 'Monitors',
                    'route' => 'monitors.index',
                    'active' => 'monitors.*',
                    'icon' => 'M2 12h5l3-8 4 16 3-8h5',
                ],
                [
                    'name' => 'Incidents',
                    'route' => 'incidents.index',
                    'active' => 'incidents.*',
                    'icon' => 'M12 3L2 21h20L12 3z M12 9v5 M12 17h.01',
                ],
            ],

            'Notifications' => [
                [
                    'name' => 'Alert Channels',
                    'route' => 'alert-channels.index',
                    'active' => 'alert-channels.*',
                    'icon' => 'M3 5h18v14H3z M3 5l9 7 9-7',
                ],
                [
                    'name' => 'Alerts History',
                    'route' => 'alerts.index',
                    'active' => 'alerts.*',
                    'icon' => 'M18 8a6 6 0 00-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9 M10 21h4',
                ],
            ],

            'Workspace' => [
                [
                    'name' => 'Members',
                    'route' => 'workspaces.members',
                    'active' => 'workspaces.members',
                    'icon' => 'M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2 M13 7a4 4 0 11-8 0 4 4 0 018 0 M17 4a4 4 0 010 7 M22 21v-2a4 4 0 00-3-4',
                ],
                [
                    'name' => 'Settings',
                    'route' => 'workspaces.settings',
                    'active' => 'workspaces.settings',
                    'icon' => 'M4 6h16 M4 12h16 M4 18h16 M8 3v6 M16 9v6 M10 15v6',
                ],
            ],
        ];
    @endphp

    <nav class="flex-1 space-y-7">

        @foreach ($groups as $group => $items)

            <div>
                <h2 class="mb-3 px-3 text-[11px] font-semibold
                           uppercase tracking-widest text-slate-500">
                    {{ $group }}
                </h2>

                <div class="space-y-1">

                    @foreach ($items as $item)

                        <a href="{{ route($item['route']) }}"
                           @if(request()->routeIs($item['active']))
                               aria-current="page"
                           @endif
                           @class([
                               'flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition-all duration-200',
                               'bg-brand-500 text-white shadow-lg shadow-indigo-500/20'
                                   => request()->routeIs($item['active']),
                               'text-slate-300 hover:bg-white/10 hover:text-white'
                                   => !request()->routeIs($item['active']),
                           ])>

                            <svg class="h-5 w-5 shrink-0"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="1.7"
                                 stroke-linecap="round"
                                 stroke-linejoin="round"
                                 aria-hidden="true">

                                <path d="{{ $item['icon'] }}"/>

                            </svg>

                            {{ $item['name'] }}

                        </a>

                    @endforeach

                </div>
            </div>

        @endforeach

    </nav>

    <!-- Public Status Page -->
    <div class="mt-8 border-t border-white/10 pt-5">

        <a href="{{ route('status.show', ['slug' => 'observer-team']) }}"
           target="_blank"
           rel="noopener"
           class="flex items-center justify-between rounded-xl
                  border border-indigo-500/20 bg-indigo-500/10
                  px-4 py-3 text-sm font-medium text-indigo-300
                  transition hover:bg-indigo-500/20">

            <span>Public Status Page</span>

            <svg class="h-4 w-4"
                 fill="none" viewBox="0 0 24 24"
                 stroke="currentColor" stroke-width="2">
                <path d="M7 17L17 7 M7 7h10v10"/>
            </svg>

        </a>

    </div>

</div>