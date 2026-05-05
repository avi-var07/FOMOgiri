<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FOMOgiri — Reset Password</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #080812; }
        .input-field { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: white; transition: all 0.2s; }
        .input-field:focus { outline: none; border-color: rgba(168,85,247,0.6); background: rgba(168,85,247,0.08); box-shadow: 0 0 0 3px rgba(168,85,247,0.15); }
        .input-field::placeholder { color: rgba(255,255,255,0.3); }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6" style="background: radial-gradient(ellipse at top, #1a0533 0%, #080812 60%);">
    <div class="w-full max-w-md animate-slide-up">
        <div class="text-center mb-8">
            <span class="text-5xl animate-float inline-block">🔐</span>
            <h1 class="text-3xl font-bold text-white mt-4">Reset Password</h1>
            <p class="text-gray-500 mt-2">We'll send you a link to get back in</p>
        </div>

        @if(session('status'))
            <div class="mb-6 bg-green-500/10 border border-green-500/20 text-green-400 px-4 py-3 rounded-xl text-sm text-center">{{ session('status') }}</div>
        @endif

        <div class="rounded-2xl p-8" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08);">
            <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Email address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="you@example.com"
                        class="input-field w-full rounded-xl px-4 py-3 text-sm @error('email') border-red-500/50 @enderror">
                    @error('email')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="w-full btn-shimmer text-white font-bold py-3.5 rounded-xl text-sm hover:scale-[1.02] transition-all">
                    Send Reset Link 📧
                </button>
            </form>
        </div>

        <p class="text-center text-sm text-gray-500 mt-6">
            <a href="{{ route('login') }}" class="text-purple-400 hover:text-purple-300 transition-colors">← Back to login</a>
        </p>
    </div>
</body>
</html>
