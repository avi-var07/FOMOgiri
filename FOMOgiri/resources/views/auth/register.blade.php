<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FOMOgiri — Join the Party</title>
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
<body class="min-h-screen flex items-center justify-center p-6" style="background: radial-gradient(ellipse at top, #1a0533 0%, #080812 60%);">

    {{-- Ambient orbs --}}
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-20 -right-20 w-96 h-96 rounded-full opacity-20 animate-float" style="background: radial-gradient(circle, #ec4899, transparent 70%);"></div>
        <div class="absolute bottom-0 -left-20 w-80 h-80 rounded-full opacity-15 animate-float delay-400" style="background: radial-gradient(circle, #7c3aed, transparent 70%);"></div>
    </div>

    <div class="relative z-10 w-full max-w-lg animate-slide-up">
        <div class="text-center mb-8">
            <a href="{{ route('login') }}" class="inline-flex items-center gap-2 mb-4">
                <span class="text-4xl animate-float inline-block">🎉</span>
                <span class="text-2xl font-extrabold gradient-text">FOMOgiri</span>
            </a>
            <h1 class="text-3xl font-bold text-white">Join the party 🥳</h1>
            <p class="text-gray-500 mt-2">Create your account and start discovering</p>
        </div>

        <div class="rounded-2xl p-8" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08);">
            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-400 mb-1.5">Full Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="Alex Johnson"
                            class="input-field w-full rounded-xl px-4 py-3 text-sm @error('name') border-red-500/50 @enderror">
                        @error('name')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-400 mb-1.5">Username</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 text-sm">@</span>
                            <input type="text" name="username" value="{{ old('username') }}" required placeholder="alexj"
                                class="input-field w-full rounded-xl pl-7 pr-4 py-3 text-sm @error('username') border-red-500/50 @enderror">
                        </div>
                        @error('username')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-400 mb-1.5">Email address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="you@example.com"
                        class="input-field w-full rounded-xl px-4 py-3 text-sm @error('email') border-red-500/50 @enderror">
                    @error('email')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-400 mb-1.5">Password</label>
                        <input type="password" name="password" required placeholder="Min. 8 characters"
                            class="input-field w-full rounded-xl px-4 py-3 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-400 mb-1.5">Confirm Password</label>
                        <input type="password" name="password_confirmation" required placeholder="Repeat password"
                            class="input-field w-full rounded-xl px-4 py-3 text-sm">
                    </div>
                </div>

                <button type="submit" class="w-full btn-shimmer text-white font-bold py-3.5 rounded-xl text-sm hover:scale-[1.02] active:scale-[0.98] transition-all shadow-lg shadow-purple-500/25 mt-2">
                    Create my account ✨
                </button>
            </form>
        </div>

        <p class="text-center text-sm text-gray-500 mt-6">
            Already have an account?
            <a href="{{ route('login') }}" class="text-purple-400 hover:text-purple-300 font-semibold transition-colors">Log in →</a>
        </p>
    </div>
</body>
</html>
