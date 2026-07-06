<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Learning Studio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-[#0a1f17] via-[#0f2f24] to-[#0d2b1e] flex items-center justify-center p-4">

<div class="w-full max-w-md">

    {{-- Logo --}}
    <div class="flex flex-col items-center mb-8">
        <div class="w-16 h-16 rounded-2xl bg-amber-400 text-[#0f2f24] font-black flex items-center justify-center text-2xl mb-4 shadow-lg shadow-amber-400/30">
            SP
        </div>
        <h1 class="text-2xl font-black text-white tracking-tight">Learning Studio</h1>
        <p class="text-green-400/80 text-sm mt-1">Admin Panel</p>
    </div>

    {{-- Card --}}
    <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-8 shadow-2xl">

        <h2 class="text-lg font-bold text-white mb-1">Selamat Datang</h2>
        <p class="text-green-200/60 text-sm mb-6">Masuk ke panel admin untuk mengelola platform.</p>

        {{-- Error --}}
        @if(session('error'))
            <div class="mb-4 flex items-start gap-2 bg-red-500/10 border border-red-500/30 text-red-300 rounded-xl px-4 py-3 text-sm">
                <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126z"/>
                </svg>
                {{ session('error') }}
            </div>
        @endif

        {{-- Success --}}
        @if(session('success'))
            <div class="mb-4 flex items-start gap-2 bg-green-500/10 border border-green-500/30 text-green-300 rounded-xl px-4 py-3 text-sm">
                <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.post') }}" class="space-y-5">
            @csrf

            {{-- Email --}}
            <div>
                <label for="email" class="block text-sm font-semibold text-green-100 mb-1.5">Email</label>
                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email') }}"
                       required
                       autofocus
                       placeholder="admin@example.com"
                       class="w-full bg-white/5 border border-white/10 text-white placeholder-white/30 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400/60 focus:border-amber-400/60 transition-all
                              @error('email') border-red-500/50 ring-1 ring-red-500/30 @enderror">
                @error('email')
                    <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div>
                <label for="password" class="block text-sm font-semibold text-green-100 mb-1.5">Password</label>
                <input type="password"
                       id="password"
                       name="password"
                       required
                       placeholder="••••••••"
                       class="w-full bg-white/5 border border-white/10 text-white placeholder-white/30 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400/60 focus:border-amber-400/60 transition-all
                              @error('password') border-red-500/50 ring-1 ring-red-500/30 @enderror">
                @error('password')
                    <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Remember --}}
            <div class="flex items-center gap-2">
                <input type="checkbox" id="remember" name="remember" value="1"
                       class="w-4 h-4 rounded border-white/20 bg-white/5 text-amber-400 focus:ring-amber-400/40">
                <label for="remember" class="text-sm text-green-200/70">Ingat saya</label>
            </div>

            {{-- Submit --}}
            <button type="submit"
                    class="w-full bg-amber-400 hover:bg-amber-300 text-[#0f2f24] font-black py-3 rounded-xl text-sm transition-all duration-200 shadow-lg shadow-amber-400/20 hover:shadow-amber-400/30 hover:scale-[1.01] active:scale-[0.99]">
                Masuk ke Panel Admin
            </button>
        </form>
    </div>

    <p class="text-center text-white/20 text-xs mt-6">© {{ date('Y') }} Learning Studio. All rights reserved.</p>
</div>

</body>
</html>
