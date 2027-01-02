<div class="flex w-full items-center justify-between gap-4">

    <!-- Left Section -->
    <div class="flex flex-1 items-center gap-4">

        <!-- Mobile Menu Button -->
        <button
            type="button"
            @click="sidebarOpen = !sidebarOpen"
            :aria-expanded="sidebarOpen"
            aria-controls="sidebar"
            aria-label="Toggle sidebar"
            class="rounded-lg border border-gray-200 p-2
                   text-gray-600 hover:bg-gray-100 lg:hidden">

            <svg class="h-6 w-6" fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round"
                      d="M4 6h16M4 12h16M4 18h16"/>
            </svg>

        </button>

        <!-- Search -->
        <form action="{{ route('monitors.index') }}"
              method="GET"
              class="relative hidden w-full max-w-md md:block">

            <svg class="absolute left-4 top-1/2 h-5 w-5
                        -translate-y-1/2 text-gray-400"
                 fill="none" viewBox="0 0 24 24"
                 stroke="currentColor" stroke-width="1.8">

                <circle cx="11" cy="11" r="7"/>
                <path stroke-linecap="round" d="M16 16l5 5"/>

            </svg>

            <input
                type="search"
                name="search"
                aria-label="Search monitors"
                placeholder="Search monitors..."
                class="h-11 w-full rounded-xl border
                       border-gray-200 bg-gray-50
                       pl-12 pr-4 text-sm text-gray-700
                       outline-none transition
                       placeholder:text-gray-400
                       focus:border-indigo-400
                       focus:ring-4 focus:ring-indigo-500/10">

        </form>

    </div>

    <!-- Right Section -->
    <div class="flex items-center gap-3 sm:gap-5">

        <!-- Alerts -->
        <a href="{{ route('alerts.index') }}"
           aria-label="Alerts history"
           class="flex h-10 w-10 items-center justify-center
                  rounded-full border border-gray-200
                  text-gray-500 transition
                  hover:bg-gray-100 hover:text-indigo-600">

            <svg class="h-5 w-5"
                 fill="none" viewBox="0 0 24 24"
                 stroke="currentColor" stroke-width="1.8">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M18 8a6 6 0 00-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9 M10 21h4"/>

            </svg>

        </a>

        <!-- Add Monitor -->
        <a href="{{ route('monitors.create') }}"
           aria-label="Add monitor"
           class="flex h-11 items-center justify-center
                  gap-2 rounded-xl bg-brand-500
                  px-4 text-sm font-medium text-white
                  shadow-md shadow-indigo-500/20
                  transition hover:bg-brand-600">

            <svg class="h-5 w-5"
                 fill="none" viewBox="0 0 24 24"
                 stroke="currentColor" stroke-width="2">

                <path stroke-linecap="round"
                      d="M12 5v14M5 12h14"/>

            </svg>

            <span class="hidden sm:inline">
                Add Monitor
            </span>

        </a>

        <!-- Divider -->
        <div class="hidden h-8 w-px bg-gray-200 sm:block"></div>

        <!-- Profile Dropdown -->
        <div x-data="{ open: false }"
             @click.outside="open = false"
             @keydown.escape.window="open = false"
             class="relative">

            <button
                type="button"
                @click="open = !open"
                :aria-expanded="open"
                aria-label="Account menu"
                class="flex items-center gap-3">

                <!-- Avatar -->
                <div class="flex h-10 w-10 items-center
                            justify-center rounded-full
                            bg-indigo-100 text-sm
                            font-semibold text-indigo-600">
                    OX
                </div>

                <!-- User Info -->
                <div class="hidden text-left xl:block">
                    <p class="text-sm font-semibold text-gray-800">
                        Observer X
                    </p>

                    <p class="text-xs text-gray-500">
                        Workspace Owner
                    </p>
                </div>

                <!-- Arrow -->
                <svg :class="open && 'rotate-180'"
                     class="hidden h-4 w-4 text-gray-500
                            transition-transform sm:block"
                     fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="2">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M6 9l6 6 6-6"/>

                </svg>

            </button>

            <!-- Dropdown Menu -->
            <div x-show="open"
                 x-cloak
                 x-transition
                 class="absolute right-0 top-full z-50 mt-3
                        w-56 rounded-2xl border border-gray-100
                        bg-white p-2 shadow-xl">

                <div class="border-b border-gray-100 px-3 py-3">
                    <p class="text-sm font-semibold text-gray-800">
                        Observer X
                    </p>

                    <p class="mt-1 text-xs text-gray-500">
                        Workspace Owner
                    </p>
                </div>

                <div class="mt-2 space-y-1">

                    <a href="{{ route('workspaces.settings') }}"
                       class="block rounded-lg px-3 py-2.5
                              text-sm text-gray-600
                              hover:bg-indigo-50
                              hover:text-indigo-600">
                        Workspace Settings
                    </a>

                    <a href="{{ route('workspaces.members') }}"
                       class="block rounded-lg px-3 py-2.5
                              text-sm text-gray-600
                              hover:bg-indigo-50
                              hover:text-indigo-600">
                        Team Members
                    </a>

                    <a href="{{ route('alerts.index') }}"
                       class="block rounded-lg px-3 py-2.5
                              text-sm text-gray-600
                              hover:bg-indigo-50
                              hover:text-indigo-600">
                        Alerts History
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>