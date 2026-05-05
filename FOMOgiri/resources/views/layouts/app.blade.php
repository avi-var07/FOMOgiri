<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>FOMOgiri — @yield('title', 'Discover Local Events')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .bg-app { background: #080812; }
        .nav-glass {
            background: rgba(8, 8, 18, 0.85);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(168, 85, 247, 0.15);
        }
        .dropdown-menu { display: none; }
        .dropdown:hover .dropdown-menu { display: block; }
    </style>
</head>
<body class="bg-app text-white min-h-screen">

    {{-- Ambient background orbs --}}
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
        <div class="absolute -top-40 -left-40 w-96 h-96 rounded-full opacity-20 animate-float" style="background: radial-gradient(circle, #7c3aed, transparent 70%);"></div>
        <div class="absolute top-1/3 -right-40 w-80 h-80 rounded-full opacity-15 animate-float delay-300" style="background: radial-gradient(circle, #ec4899, transparent 70%);"></div>
        <div class="absolute bottom-0 left-1/3 w-72 h-72 rounded-full opacity-10 animate-float delay-500" style="background: radial-gradient(circle, #06b6d4, transparent 70%);"></div>
    </div>

    {{-- Navigation --}}
    <nav class="nav-glass sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 flex items-center justify-between h-16">
            {{-- Logo --}}
            <a href="{{ auth()->check() ? route('feed.index') : route('login') }}" class="flex items-center gap-2 group">
                <span class="text-2xl animate-float inline-block">🎉</span>
                <span class="text-xl font-extrabold gradient-text">FOMOgiri</span>
            </a>

            {{-- Center nav links --}}
            @auth
            <div class="hidden md:flex items-center gap-1">
                <a href="{{ route('feed.index') }}" class="px-4 py-2 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('feed.*') ? 'bg-purple-500/20 text-purple-300' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                    🏠 Feed
                </a>
                <a href="{{ route('events.index') }}" class="px-4 py-2 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('events.*') ? 'bg-purple-500/20 text-purple-300' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                    📅 Events
                </a>
                <a href="{{ route('search.index') }}" class="px-4 py-2 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('search.*') ? 'bg-purple-500/20 text-purple-300' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                    🔍 Explore
                </a>
            </div>
            @endauth

            {{-- Right side --}}
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('events.create') }}" class="hidden sm:flex items-center gap-2 btn-shimmer text-white text-sm font-semibold px-4 py-2 rounded-xl transition-all hover:scale-105 active:scale-95">
                        ✨ Create
                    </a>

                    <a href="{{ route('messages.index') }}" class="relative p-2.5 rounded-xl text-gray-400 hover:text-white hover:bg-white/10 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                    </a>

                    <a href="{{ route('notifications.index') }}" class="relative p-2.5 rounded-xl text-gray-400 hover:text-white hover:bg-white/10 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        @if(auth()->user()->unreadNotifications->count() > 0)
                            <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-pink-500 rounded-full animate-pulse"></span>
                        @endif
                    </a>

                    <div class="dropdown relative">
                        <button class="flex items-center gap-2 p-1 rounded-xl hover:bg-white/10 transition-all">
                            <img src="{{ auth()->user()->profile_picture_url }}" class="w-8 h-8 rounded-xl object-cover ring-2 ring-purple-500/50" alt="">
                            <svg class="w-3 h-3 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                        </button>
                        <div class="dropdown-menu absolute right-0 mt-2 w-52 rounded-2xl overflow-hidden shadow-2xl" style="background: #12121f; border: 1px solid rgba(168,85,247,0.2);">
                            <div class="px-4 py-3 border-b border-white/5">
                                <p class="text-sm font-semibold text-white">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-gray-500">@{{ auth()->user()->username }}</p>
                            </div>
                            <div class="py-1">
                                <a href="{{ route('profile.show', auth()->user()) }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-300 hover:bg-white/5 hover:text-white transition-all">👤 My Profile</a>
                                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-300 hover:bg-white/5 hover:text-white transition-all">⚙️ Edit Profile</a>
                                @if(auth()->user()->is_admin)
                                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-purple-400 hover:bg-purple-500/10 transition-all">🛡️ Admin Panel</a>
                                @endif
                                <div class="border-t border-white/5 mt-1 pt-1">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 text-sm text-red-400 hover:bg-red-500/10 transition-all">🚪 Logout</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-sm text-gray-400 hover:text-white px-4 py-2 rounded-xl hover:bg-white/5 transition-all">Login</a>
                    <a href="{{ route('register') }}" class="btn-shimmer text-white text-sm font-semibold px-4 py-2 rounded-xl hover:scale-105 transition-all">Join Free</a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="fixed top-20 right-4 z-50 animate-slide-up">
            <div class="flex items-center gap-3 bg-green-500/20 border border-green-500/30 text-green-300 px-5 py-3 rounded-2xl shadow-2xl backdrop-blur-xl">
                <span class="text-lg">✅</span>
                <span class="text-sm font-medium">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="fixed top-20 right-4 z-50 animate-slide-up">
            <div class="flex items-start gap-3 bg-red-500/20 border border-red-500/30 text-red-300 px-5 py-3 rounded-2xl shadow-2xl backdrop-blur-xl max-w-sm">
                <span class="text-lg mt-0.5">⚠️</span>
                <ul class="text-sm space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <main class="relative z-10 max-w-7xl mx-auto px-4 py-8">
        @yield('content')
    </main>

    @stack('scripts')

    <script>
        // Auto-dismiss flash messages
        setTimeout(() => {
            document.querySelectorAll('.fixed.top-20').forEach(el => {
                el.style.transition = 'opacity 0.5s';
                el.style.opacity = '0';
                setTimeout(() => el.remove(), 500);
            });
        }, 4000);
    </script>
</body>
</html>
