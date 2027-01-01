<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Observer X')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    x-data="{ sidebarOpen: false }"
    @keydown.escape.window="sidebarOpen = false"
    class="min-h-screen bg-background font-sans antialiased"
>

    <!-- Mobile Overlay -->
    <div
        x-cloak
        x-show="sidebarOpen"
        x-transition.opacity
        @click="sidebarOpen = false"
        class="fixed inset-0 z-40 bg-black/50 lg:hidden"
    ></div>

    <!-- Sidebar -->
    <aside
        id="sidebar"
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        class="fixed left-0 top-0 z-50 h-screen w-64
               overflow-y-auto bg-sidebar text-white
               transition-transform duration-300
               lg:translate-x-0"
    >
        @includeIf('layouts.sidebar')
        @yield('sidebar')
    </aside>

    <!-- Main Layout -->
    <div class="min-h-screen lg:ml-64">

        <!-- Header -->
        <header
            class="sticky top-0 z-30 flex h-18 items-center
                   justify-between border-b border-gray-200
                   bg-white px-6"
        >
            @includeIf('layouts.header')
            @yield('header')
        </header>

        <!-- Page Content -->
        <main class="p-4 sm:p-6 lg:p-8">
            @yield('content')
        </main>

    </div>

</body>
</html>