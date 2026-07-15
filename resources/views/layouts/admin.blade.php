<!DOCTYPE html>
<html lang="id" class="h-full bg-gray-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — Learning Studio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full">

<div class="flex h-screen overflow-hidden">

    {{-- ===== SIDEBAR ===== --}}
    <aside class="w-64 flex-shrink-0 flex flex-col bg-[#0f2f24] text-white overflow-y-auto">

        {{-- Brand --}}
        <div class="flex items-center gap-3 px-5 py-6">
            <div class="w-10 h-10 rounded-lg bg-amber-400 text-[#0f2f24] font-black flex items-center justify-center text-sm flex-shrink-0">
                SP
            </div>
            <div>
                <p class="font-black text-base leading-tight">Learning Studio</p>
                <p class="text-[11px] text-green-300 leading-tight mt-0.5">Admin Panel</p>
            </div>
        </div>

        {{-- Divider --}}
        <div class="mx-4 border-t border-white/10 mb-4"></div>

        {{-- Nav --}}
        <nav class="flex-1 px-3 space-y-1">
            <p class="px-3 text-[10px] font-black uppercase tracking-widest text-green-400/70 mb-2">Konten</p>

            <a href="{{ route('learning.materials.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-colors
                      {{ request()->routeIs('learning.*') ? 'bg-white/20 text-white' : 'text-green-100 hover:bg-white/10' }}">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                Materi Learning
            </a>

            <a href="{{ route('admin.packages.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-colors
                      {{ request()->routeIs('admin.packages.*') ? 'bg-white/20 text-white' : 'text-green-100 hover:bg-white/10' }}">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
                </svg>
                Paket Kursus
            </a>

            <a href="{{ route('admin.users.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-colors
                      {{ request()->routeIs('admin.users.*') ? 'bg-white/20 text-white' : 'text-green-100 hover:bg-white/10' }}">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                </svg>
                Manajemen User
            </a>

            {{-- ===== PEMBAYARAN ===== --}}
            <div class="pt-3 pb-1">
                <p class="px-3 text-[10px] font-black uppercase tracking-widest text-green-400/70 mb-2">Transaksi</p>
            </div>

            <a href="{{ route('admin.payments.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-colors
                      {{ request()->routeIs('admin.payments.*') ? 'bg-white/20 text-white' : 'text-green-100 hover:bg-white/10' }}">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z"/>
                </svg>
                Pembayaran

                {{-- Badge pending --}}
                @php
                    $pendingCount = \App\Models\Payment::where('status', 'pending')->count();
                @endphp
                @if($pendingCount > 0)
                    <span class="ml-auto inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-full bg-amber-400 text-[#0f2f24] text-[10px] font-black">
                        {{ $pendingCount }}
                    </span>
                @endif
            </a>

            <a href="{{ route('admin.certificates.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-colors
                      {{ request()->routeIs('admin.certificates.*') ? 'bg-white/20 text-white' : 'text-green-100 hover:bg-white/10' }}">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Sertifikat
            </a>
        </nav>

        {{-- User info + Logout --}}
        <div class="mx-3 mb-4 mt-2">
            <div class="rounded-xl border border-white/10 bg-white/5 p-3">
                <p class="text-[11px] font-semibold text-green-100 truncate">{{ auth()->user()->name }}</p>
                <p class="text-[10px] text-green-400/60 truncate">{{ auth()->user()->email }}</p>
                <form method="POST" action="{{ route('admin.logout') }}" class="mt-2">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center gap-2 text-[11px] font-semibold text-red-300 hover:text-red-200 transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/>
                        </svg>
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- ===== MAIN CONTENT ===== --}}
    <div class="flex-1 flex flex-col overflow-hidden">

        {{-- Topbar --}}
        <header class="flex-shrink-0 bg-white border-b border-gray-200 px-8 py-4 flex items-center justify-between">
            <div>
                <h1 class="text-xl font-black text-gray-900">@yield('page_title', 'Dashboard')</h1>
                <p class="text-sm text-gray-500 mt-0.5">@yield('page_subtitle', '')</p>
            </div>
            <div class="flex items-center gap-3">
                @yield('header_actions')
            </div>
        </header>

        {{-- Scrollable body --}}
        <main class="flex-1 overflow-y-auto p-8">
            @yield('content')
        </main>
    </div>
</div>

</body>
</html>
