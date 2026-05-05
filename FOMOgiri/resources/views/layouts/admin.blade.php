<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin — FOMOgiri</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="flex">
        {{-- Sidebar --}}
        <aside class="w-56 bg-gray-900 text-white min-h-screen flex flex-col">
            <div class="p-4 text-lg font-bold border-b border-gray-700">🎉 FOMOgiri Admin</div>
            <nav class="flex-1 p-4 space-y-1 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-3 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-700' : '' }}">📊 Dashboard</a>
                <a href="{{ route('admin.users.index') }}" class="flex items-center gap-2 px-3 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('admin.users.*') ? 'bg-gray-700' : '' }}">👥 Users</a>
                <a href="{{ route('admin.events.index') }}" class="flex items-center gap-2 px-3 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('admin.events.*') ? 'bg-gray-700' : '' }}">📅 Events</a>
                <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-2 px-3 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('admin.categories.*') ? 'bg-gray-700' : '' }}">🏷️ Categories</a>
                <hr class="border-gray-700 my-2">
                <a href="{{ route('feed.index') }}" class="flex items-center gap-2 px-3 py-2 rounded hover:bg-gray-700">← Back to App</a>
            </nav>
        </aside>

        {{-- Main --}}
        <div class="flex-1">
            <header class="bg-white border-b border-gray-200 px-6 py-3 flex items-center justify-between">
                <h1 class="font-semibold text-gray-800">@yield('admin-title', 'Dashboard')</h1>
                <span class="text-sm text-gray-500">{{ auth()->user()->name }}</span>
            </header>

            <main class="p-6">
                @if(session('success'))
                    <div class="mb-4 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg text-sm">{{ session('success') }}</div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
