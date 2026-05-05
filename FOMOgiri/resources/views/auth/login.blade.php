<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FOMOgiri — Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #080812; }
        .input-field {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            color: white;
            transition: all 0.2s;
        }
        .input-field:focus {
            outline: none;
            border-color: rgba(168,85,247,0.6);
            background: rgba(168,85,247,0.08);
            box-shadow: 0 0 0 3px rgba(168,85,247,0.15);
        }
        .input-field::placeholder { color: rgba(255,255,255,0.3); }
    </style>
</head>
<body class="min-h-screen flex">

    {{-- Left panel - branding --}}
    <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden items-center justify-center p-12" style="background: linear-gradient(135deg, #0f0520 0%, #1a0533 50%, #0a0a1a 100%);">
        {{-- Animated orbs --}}
        <div class="absolute top-20 left-20 w-64 h-64 rounded-full opacity-30 animate-float" style="background: radial-gradient(circle, #7c3aed, transparent 70%);"></div>
        <div class="absolute bottom-20 right-10 w-48 h-48 rounded-full opacity-25 animate-float delay-300" style="background: radial-gradient(circle, #ec4899, transparent 70%);"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-80 h-80 rounded-full opacity-10 animate-spin-slow" style="background: conic-gradient(from 0deg, #7c3aed, #ec4899, #06b6d4, #7c3aed);"></div>

        <div class="relative z-10 text-center">
            <div class="text-7xl mb-6 animate-float inline-block">🎉</div>
            <h1 class="text-5xl font-extrabold gradient-text mb-4">FOMOgiri</h1>
            <p class="text-gray-400 text-lg mb-8">Don't miss out on what's happening around you</p>

            <div class="space-y-4 text-left">
                @foreach(['🎵 Discover live music & concerts', '🍕 Find food festivals near you', '🤝 Connect with your community', '📍 Events happening right now'] as $feature)
                <div class="flex items-center gap-3 glass rounded-xl px-4 py-3 animate-slide-up">
                    <span class="text-lg">{{ explode(' ', $feature)[0] }}</span>
                    <span class="text-gray-300 text-sm">{{ implode(' ', array_slice(explode(' ', $feature), 1)) }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Right panel - form --}}
    <div class="w-full lg:w-1/2 flex items-center justify-center p-8">
        <div class="w-full max-w-md animate-slide-up">
            <div class="lg:hidden text-center mb-8">
                <span class="text-5xl animate-float inline-block">🎉</span>
                <h1 class="text-3xl font-extrabold gradient-text mt-2">FOMOgiri</h1>
            </div>

            <h2 class="text-3xl font-bold text-white mb-2">Welcome back 👋</h2>
            <p class="text-gray-500 mb-8">Log in to see what you've been missing</p>

            @if(session('status'))
                <div class="mb-6 bg-green-500/10 border border-green-500/20 text-green-400 px-4 py-3 rounded-xl text-sm">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Email address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="you@example.com"
                        class="input-field w-full rounded-xl px-4 py-3 text-sm @error('email') border-red-500/50 @enderror">
                    @error('email')<p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Password</label>
                    <input type="password" name="password" required placeholder="••••••••"
                        class="input-field w-full rounded-xl px-4 py-3 text-sm">
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 text-sm text-gray-400 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded accent-purple-500">
                        Remember me
                    </label>
                    <a href="{{ route('password.request') }}" class="text-sm text-purple-400 hover:text-purple-300 transition-colors">Forgot password?</a>
                </div>

                <button type="submit" class="w-full btn-shimmer text-white font-bold py-3.5 rounded-xl text-sm hover:scale-[1.02] active:scale-[0.98] transition-all shadow-lg shadow-purple-500/25">
                    Log in to FOMOgiri 🚀
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-gray-500 text-sm">
                    New here?
                    <a href="{{ route('register') }}" class="text-purple-400 hover:text-purple-300 font-semibold transition-colors">Create an account →</a>
                </p>
            </div>

            {{-- Demo credentials hint --}}
            <div class="mt-6 p-4 rounded-xl" style="background: rgba(168,85,247,0.08); border: 1px solid rgba(168,85,247,0.15);">
                <p class="text-xs text-gray-500 text-center">Demo: <span class="text-purple-400">demo@fomogiri.com</span> / <span class="text-purple-400">password</span></p>
            </div>
        </div>
    </div>
</body>
</html>
