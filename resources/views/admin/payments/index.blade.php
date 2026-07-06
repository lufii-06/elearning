@extends('layouts.admin')

@section('title', 'Pembayaran')
@section('page_title', 'Pembayaran')
@section('page_subtitle', 'Kelola dan verifikasi pembayaran dari pengguna.')

@section('content')

{{-- Alert --}}
@if(session('success'))
    <div class="mb-6 flex items-start gap-3 bg-green-50 border border-green-200 text-green-800 rounded-xl px-4 py-3 text-sm font-medium">
        <svg class="w-5 h-5 text-green-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="mb-6 flex items-start gap-3 bg-red-50 border border-red-200 text-red-800 rounded-xl px-4 py-3 text-sm font-medium">
        <svg class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126z"/>
        </svg>
        {{ session('error') }}
    </div>
@endif

{{-- Summary Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    @php
        $cards = [
            ['label' => 'Total',     'count' => $counts['all'],      'color' => 'gray',   'icon' => 'M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z'],
            ['label' => 'Menunggu',  'count' => $counts['pending'],  'color' => 'amber',  'icon' => 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['label' => 'Disetujui', 'count' => $counts['approved'], 'color' => 'green',  'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['label' => 'Ditolak',   'count' => $counts['rejected'], 'color' => 'red',    'icon' => 'M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
        ];
        $colorMap = [
            'gray'  => ['bg' => 'bg-gray-50',   'text' => 'text-gray-600',  'icon' => 'text-gray-400',  'num' => 'text-gray-900'],
            'amber' => ['bg' => 'bg-amber-50',   'text' => 'text-amber-700', 'icon' => 'text-amber-500', 'num' => 'text-amber-800'],
            'green' => ['bg' => 'bg-green-50',   'text' => 'text-green-700', 'icon' => 'text-green-500', 'num' => 'text-green-800'],
            'red'   => ['bg' => 'bg-red-50',     'text' => 'text-red-700',   'icon' => 'text-red-400',   'num' => 'text-red-800'],
        ];
    @endphp

    @foreach($cards as $card)
        @php $c = $colorMap[$card['color']]; @endphp
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl {{ $c['bg'] }} flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 {{ $c['icon'] }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $card['icon'] }}"/>
                </svg>
            </div>
            <div>
                <p class="text-2xl font-black {{ $c['num'] }}">{{ $card['count'] }}</p>
                <p class="text-xs font-semibold {{ $c['text'] }}">{{ $card['label'] }}</p>
            </div>
        </div>
    @endforeach
</div>

{{-- Filter Tabs --}}
<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
    <div class="flex items-center gap-1 px-4 pt-4 border-b border-gray-100 pb-0">
        @foreach(['all' => 'Semua', 'pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'] as $key => $label)
            <a href="{{ route('admin.payments.index', ['status' => $key]) }}"
               class="px-4 py-2 text-sm font-semibold rounded-t-lg transition-colors border-b-2
                      {{ $status === $key
                          ? 'border-green-600 text-green-700 bg-green-50/50'
                          : 'border-transparent text-gray-500 hover:text-gray-700 hover:bg-gray-50' }}">
                {{ $label }}
                <span class="ml-1 text-xs font-bold opacity-60">{{ $counts[$key] }}</span>
            </a>
        @endforeach
    </div>

    @if($payments->isEmpty())
        <div class="flex flex-col items-center justify-center py-16 text-center">
            <div class="w-16 h-16 rounded-2xl bg-gray-100 flex items-center justify-center mb-4">
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z"/>
                </svg>
            </div>
            <p class="text-sm font-semibold text-gray-700">Belum ada data pembayaran</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50/60">
                        <th class="text-left text-xs font-bold text-gray-500 uppercase tracking-wider px-6 py-3">#</th>
                        <th class="text-left text-xs font-bold text-gray-500 uppercase tracking-wider px-4 py-3">Pengguna</th>
                        <th class="text-left text-xs font-bold text-gray-500 uppercase tracking-wider px-4 py-3">Paket</th>
                        <th class="text-left text-xs font-bold text-gray-500 uppercase tracking-wider px-4 py-3">Jumlah</th>
                        <th class="text-left text-xs font-bold text-gray-500 uppercase tracking-wider px-4 py-3">Metode</th>
                        <th class="text-left text-xs font-bold text-gray-500 uppercase tracking-wider px-4 py-3">Status</th>
                        <th class="text-left text-xs font-bold text-gray-500 uppercase tracking-wider px-4 py-3">Tanggal</th>
                        <th class="text-right text-xs font-bold text-gray-500 uppercase tracking-wider px-6 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($payments as $payment)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-4 text-gray-400 font-mono text-xs">{{ $payment->id }}</td>

                        {{-- User --}}
                        <td class="px-4 py-4">
                            <p class="font-semibold text-gray-900 text-sm">{{ $payment->user->name ?? '—' }}</p>
                            <p class="text-xs text-gray-400">{{ $payment->user->email ?? '' }}</p>
                        </td>

                        {{-- Paket --}}
                        <td class="px-4 py-4">
                            <p class="font-semibold text-gray-800 text-sm">{{ $payment->menu_name ?? ($payment->package->display_name ?? '—') }}</p>
                        </td>

                        {{-- Jumlah --}}
                        <td class="px-4 py-4 font-bold text-gray-800">
                            {{ $payment->formatted_amount }}
                        </td>

                        {{-- Metode --}}
                        <td class="px-4 py-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 text-xs font-semibold">
                                {{ $payment->method_label }}
                            </span>
                        </td>

                        {{-- Status --}}
                        <td class="px-4 py-4">
                            @php
                                $statusConfig = [
                                    'pending'  => 'bg-amber-100 text-amber-700 ring-amber-200',
                                    'approved' => 'bg-green-100 text-green-700 ring-green-200',
                                    'rejected' => 'bg-red-100 text-red-700 ring-red-200',
                                ];
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold ring-1 {{ $statusConfig[$payment->status] ?? 'bg-gray-100 text-gray-600' }}">
                                {{ $payment->status_label }}
                            </span>
                        </td>

                        {{-- Tanggal --}}
                        <td class="px-4 py-4 text-xs text-gray-500">
                            {{ $payment->created_at->format('d M Y') }}<br>
                            <span class="text-gray-400">{{ $payment->created_at->format('H:i') }}</span>
                        </td>

                        {{-- Aksi --}}
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.payments.show', $payment->id) }}"
                               class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-600 hover:text-emerald-700 bg-emerald-50 hover:bg-emerald-100 px-3 py-1.5 rounded-lg transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                Detail
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($payments->hasPages())
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $payments->links() }}
            </div>
        @endif
    @endif
</div>

@endsection
