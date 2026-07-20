<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — Learning Studio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="h-full bg-gray-100 font-sans">

<div class="min-h-screen flex flex-col">

    {{-- ===== TOP NAVBAR ===== --}}
    <nav class="bg-gray-900 shadow-lg sticky top-0 z-50">
        <div class="max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">

                {{-- Brand --}}
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-yellow-400 flex items-center justify-center flex-shrink-0 shadow-md">
                        <span class="text-gray-900 font-black text-xs">SP</span>
                    </div>
                    <span class="font-black text-white text-base tracking-tight">Learning Studio</span>
                    <span class="hidden sm:inline text-yellow-400/80 text-xs font-bold border-l border-gray-700 pl-3 ml-0.5 uppercase tracking-wider">Hakim Admin</span>
                </a>

                {{-- Nav Links --}}
                <div class="hidden md:flex items-center gap-1">
                    {{-- Dashboard --}}
                    <a href="{{ route('admin.dashboard') }}"
                       class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-semibold transition-all duration-150
                              {{ request()->routeIs('admin.dashboard') ? 'bg-yellow-400 text-gray-900 shadow-sm font-bold' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/>
                        </svg>
                        Dashboard
                    </a>

                    {{-- Materi --}}
                    <a href="{{ route('learning.materials.index') }}"
                       class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-semibold transition-all duration-150
                              {{ request()->routeIs('learning.*') ? 'bg-yellow-400 text-gray-900 shadow-sm font-bold' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        Materi
                    </a>

                    {{-- Paket --}}
                    <a href="{{ route('admin.packages.index') }}"
                       class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-semibold transition-all duration-150
                              {{ request()->routeIs('admin.packages.*') ? 'bg-yellow-400 text-gray-900 shadow-sm font-bold' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
                        </svg>
                        Paket
                    </a>

                    {{-- User --}}
                    <a href="{{ route('admin.users.index') }}"
                       class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-semibold transition-all duration-150
                              {{ request()->routeIs('admin.users.*') ? 'bg-yellow-400 text-gray-900 shadow-sm font-bold' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                        </svg>
                        User
                    </a>

                    {{-- Pembayaran --}}
                    <a href="{{ route('admin.payments.index') }}"
                       class="relative flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-semibold transition-all duration-150
                              {{ request()->routeIs('admin.payments.*') ? 'bg-yellow-400 text-gray-900 shadow-sm font-bold' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z"/>
                        </svg>
                        Pembayaran
                        @php $pendingCount = \App\Models\Payment::where('status', 'pending')->count(); @endphp
                        @if($pendingCount > 0)
                            <span class="inline-flex items-center justify-center min-w-[18px] h-[18px] px-1 rounded-full bg-yellow-400 text-gray-900 text-[10px] font-black leading-none">
                                {{ $pendingCount }}
                            </span>
                        @endif
                    </a>

                    {{-- Sertifikat --}}
                    <a href="{{ route('admin.certificates.index') }}"
                       class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-semibold transition-all duration-150
                              {{ request()->routeIs('admin.certificates.*') ? 'bg-yellow-400 text-gray-900 shadow-sm font-bold' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z"/>
                        </svg>
                        Sertifikat
                    </a>

                    {{-- Output (Laporan) --}}
                    <a href="{{ route('admin.reports.index') }}"
                       class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-semibold transition-all duration-150
                              {{ request()->routeIs('admin.reports.*') ? 'bg-yellow-400 text-gray-900 shadow-sm font-bold' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                        </svg>
                        Output
                    </a>
                </div>


                {{-- Right: User info + logout --}}
                <div class="flex items-center gap-3">
                    <div class="hidden sm:flex flex-col items-end">
                        <p class="text-xs font-bold text-white leading-tight">{{ auth()->user()->name }}</p>
                        <p class="text-[10px] text-gray-400 leading-tight">{{ auth()->user()->email }}</p>
                    </div>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit"
                                class="flex items-center gap-1.5 text-xs font-semibold text-gray-400 hover:text-yellow-400 px-3 py-2 rounded-lg hover:bg-gray-800 transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/>
                            </svg>
                            <span class="hidden sm:inline">Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    {{-- ===== PAGE HEADER ===== --}}
    <div class="bg-white border-b border-gray-200">
        <div class="max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex items-center justify-between">
            <div>
                <h1 class="text-xl font-black text-gray-900">@yield('page_title', 'Dashboard')</h1>
                <p class="text-sm text-gray-500 mt-0.5">@yield('page_subtitle', '')</p>
            </div>
            <div class="flex items-center gap-3">
                @yield('header_actions')
            </div>
        </div>
    </div>

    {{-- ===== MAIN CONTENT ===== --}}
    <main class="flex-1">
        <div class="max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            @yield('content')
        </div>
    </main>

    {{-- ===== FOOTER ===== --}}
    <footer class="bg-white border-t border-gray-200 py-4">
        <div class="max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-xs text-gray-400 text-center">© {{ date('Y') }} Learning Studio Admin Panel</p>
        </div>
    </footer>

</div>

</body>
</html>
