<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Learning Studio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white">

<div class="flex min-h-screen">

    {{-- ===== LEFT PANEL: Bold Yellow Branding ===== --}}
    <div class="hidden lg:flex lg:w-1/2 bg-yellow-400 flex-col justify-between p-12 relative overflow-hidden">

        {{-- Decorative circles --}}
        <div class="absolute -top-16 -left-16 w-64 h-64 rounded-full bg-yellow-300/50"></div>
        <div class="absolute -bottom-24 -right-12 w-80 h-80 rounded-full bg-yellow-500/40"></div>
        <div class="absolute top-1/2 -right-8 w-32 h-32 rounded-full bg-yellow-300/60"></div>

        {{-- Top brand --}}
        <div class="relative z-10">
            <div class="flex items-center gap-3">
            </div>
        </div>

        {{-- Center hero text --}}
        <div class="relative z-10">
            <p class="text-gray-900/60 text-sm font-semibold uppercase tracking-widest mb-4">Admin Panel</p>
            <h1 class="text-5xl font-black text-gray-900 leading-tight mb-6">
                Kelola<br>Platform<br>Belajar Mu.
            </h1>
            <p class="text-gray-900/70 text-base max-w-xs leading-relaxed">
                Pantau pembayaran, atur materi kursus, dan manajemen pengguna — semuanya dari satu panel.
            </p>
        </div>

        {{-- Bottom stats --}}
        <div class="relative z-10 flex items-center gap-8">
            <div>
                <p class="text-2xl font-black text-gray-900">100%</p>
                <p class="text-xs font-semibold text-gray-900/60">Aman & Terpercaya</p>
            </div>
            <div class="w-px h-10 bg-gray-900/20"></div>
            <div>
                <p class="text-2xl font-black text-gray-900">24/7</p>
                <p class="text-xs font-semibold text-gray-900/60">Akses Kapanpun</p>
            </div>
            <div class="w-px h-10 bg-gray-900/20"></div>
            <div>
                <p class="text-2xl font-black text-gray-900">∞</p>
                <p class="text-xs font-semibold text-gray-900/60">Kelola Materi</p>
            </div>
        </div>
    </div>

    {{-- ===== RIGHT PANEL: Login Form ===== --}}
    <div class="w-full lg:w-1/2 flex items-center justify-center p-8 bg-gray-50">
        <div class="w-full max-w-sm">

            {{-- Mobile brand (hanya tampil di layar kecil) --}}
            <div class="lg:hidden flex items-center gap-3 mb-10">
                <div class="w-9 h-9 bg-yellow-400 rounded-xl flex items-center justify-center">
                    <span class="text-gray-900 font-black text-xs">SP</span>
                </div>
                <span class="font-black text-gray-900 text-base">Learning Studio</span>
            </div>

            <h2 class="text-2xl font-black text-gray-900 mb-1">Selamat Datang!</h2>
            <p class="text-gray-500 text-sm mb-8">Masukkan kredensial admin untuk melanjutkan.</p>

            {{-- Error --}}
            @if(session('error'))
                <div class="mb-5 flex items-start gap-2.5 bg-red-50 border border-red-200 text-red-700 rounded-2xl px-4 py-3 text-sm">
                    <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
                    </svg>
                    {{ session('error') }}
                </div>
            @endif

            {{-- Success --}}
            @if(session('success'))
                <div class="mb-5 flex items-start gap-2.5 bg-green-50 border border-green-200 text-green-700 rounded-2xl px-4 py-3 text-sm">
                    <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.post') }}" class="space-y-4">
                @csrf

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Email</label>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           autofocus
                           placeholder="admin@example.com"
                           class="w-full border-2 rounded-2xl px-4 py-3 text-sm bg-white focus:outline-none focus:border-yellow-400 transition-colors
                                  @error('email') border-red-300 @else border-gray-200 @enderror">
                    @error('email')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label for="password" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Password</label>
                    <input type="password"
                           id="password"
                           name="password"
                           required
                           placeholder="••••••••"
                           class="w-full border-2 rounded-2xl px-4 py-3 text-sm bg-white focus:outline-none focus:border-yellow-400 transition-colors
                                  @error('password') border-red-300 @else border-gray-200 @enderror">
                    @error('password')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Remember --}}
                <div class="flex items-center gap-2 pt-1">
                    <input type="checkbox" id="remember" name="remember" value="1"
                           class="w-4 h-4 rounded border-gray-300 accent-yellow-400">
                    <label for="remember" class="text-sm text-gray-500 cursor-pointer">Ingat saya</label>
                </div>

                {{-- Submit --}}
                <button type="submit"
                        class="w-full bg-gray-900 hover:bg-gray-800 text-white font-black py-3.5 rounded-2xl text-sm transition-all duration-150 mt-2 hover:shadow-lg active:scale-[0.99]">
                    Masuk ke Panel →
                </button>
            </form>

            <p class="text-center text-gray-400 text-xs mt-10">© {{ date('Y') }} Learning Studio. All rights reserved.</p>
        </div>
    </div>

</div>

</body>
</html>
