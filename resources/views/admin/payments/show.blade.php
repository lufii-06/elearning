@extends('layouts.admin')

@section('title', 'Detail Pembayaran #' . $payment->id)
@section('page_title', 'Detail Pembayaran')
@section('page_subtitle', 'Verifikasi dan proses pembayaran pengguna.')

@section('header_actions')
    <a href="{{ route('admin.payments.index') }}"
       class="inline-flex items-center gap-2 text-sm font-semibold text-gray-600 hover:text-gray-800 bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded-lg transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
        </svg>
        Kembali
    </a>
@endsection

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

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- ===== LEFT: Info Pembayaran ===== --}}
    <div class="lg:col-span-2 space-y-6">

        {{-- Info Card --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
            <div class="flex items-start justify-between mb-5">
                <div>
                    <h2 class="text-base font-bold text-gray-900">Pembayaran #{{ $payment->id }}</h2>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $payment->created_at->format('d M Y, H:i') }} WIB</p>
                </div>
                @php
                    $statusConfig = [
                        'pending'  => 'bg-amber-100 text-amber-700 ring-amber-200',
                        'approved' => 'bg-green-100 text-green-700 ring-green-200',
                        'rejected' => 'bg-red-100 text-red-700 ring-red-200',
                    ];
                @endphp
                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-bold ring-1 {{ $statusConfig[$payment->status] ?? 'bg-gray-100 text-gray-600' }}">
                    {{ $payment->status_label }}
                </span>
            </div>

            <div class="grid grid-cols-2 gap-4">
                @php
                    $rows = [
                        ['label' => 'Pengguna',       'value' => $payment->user->name ?? '—'],
                        ['label' => 'Email',           'value' => $payment->user->email ?? '—'],
                        ['label' => 'Paket Dibeli',    'value' => $payment->menu_name ?? '—'],
                        ['label' => 'Jumlah Bayar',    'value' => $payment->formatted_amount],
                        ['label' => 'Metode',          'value' => $payment->method_label],
                        ['label' => 'Disetujui Pada',  'value' => $payment->approved_at ? $payment->approved_at->format('d M Y, H:i') : '—'],
                    ];
                @endphp
                @foreach($rows as $row)
                    <div class="bg-gray-50 rounded-xl px-4 py-3">
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">{{ $row['label'] }}</p>
                        <p class="text-sm font-semibold text-gray-800">{{ $row['value'] }}</p>
                    </div>
                @endforeach
            </div>

            @if($payment->status === 'rejected' && $payment->reject_reason)
                <div class="mt-4 bg-red-50 border border-red-200 rounded-xl px-4 py-3">
                    <p class="text-xs font-bold text-red-500 uppercase tracking-wider mb-1">Alasan Penolakan</p>
                    <p class="text-sm text-red-700">{{ $payment->reject_reason }}</p>
                </div>
            @endif
        </div>

        {{-- ===== AKSI (hanya kalau pending) ===== --}}
        @if($payment->status === 'pending')
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
            <h3 class="text-sm font-bold text-gray-900 mb-4">Tindakan</h3>

            <div class="flex flex-col sm:flex-row gap-3">
                {{-- Approve --}}
                <form method="POST" action="{{ route('admin.payments.approve', $payment->id) }}"
                      onsubmit="return confirm('Yakin ingin menyetujui pembayaran ini?')"
                      class="flex-1">
                    @csrf
                    <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-5 rounded-xl text-sm transition-all duration-200 hover:scale-[1.01] active:scale-[0.99]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                        </svg>
                        Setujui Pembayaran
                    </button>
                </form>

                {{-- Reject trigger --}}
                <button type="button"
                        onclick="document.getElementById('reject-modal').classList.remove('hidden')"
                        class="flex-1 inline-flex items-center justify-center gap-2 bg-red-50 hover:bg-red-100 text-red-600 hover:text-red-700 font-bold py-3 px-5 rounded-xl text-sm border border-red-200 transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Tolak Pembayaran
                </button>
            </div>
        </div>
        @endif

    </div>

    {{-- ===== RIGHT: Bukti Transfer ===== --}}
    <div class="space-y-6">
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
            <h3 class="text-sm font-bold text-gray-900 mb-4">Bukti Transfer</h3>

            @if($payment->proof_url)
                <a href="{{ $payment->proof_url }}" target="_blank">
                    <img src="{{ $payment->proof_url }}"
                         alt="Bukti Transfer"
                         class="w-full rounded-xl border border-gray-200 object-cover hover:opacity-90 transition-opacity cursor-zoom-in">
                </a>
                <a href="{{ $payment->proof_url }}" target="_blank"
                   class="mt-3 w-full inline-flex items-center justify-center gap-2 text-xs font-semibold text-blue-600 hover:text-blue-700 bg-blue-50 hover:bg-blue-100 py-2 rounded-lg transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                    </svg>
                    Buka di Tab Baru
                </a>
            @else
                <div class="flex flex-col items-center justify-center py-10 text-center bg-gray-50 rounded-xl border border-dashed border-gray-300">
                    <svg class="w-10 h-10 text-gray-300 mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3 12V7.5A2.25 2.25 0 015.25 5.25h13.5A2.25 2.25 0 0121 7.5v9A2.25 2.25 0 0118.75 18.75H5.25A2.25 2.25 0 013 16.5V12z"/>
                    </svg>
                    <p class="text-sm text-gray-400">Tidak ada bukti diunggah</p>
                </div>
            @endif
        </div>
    </div>

</div>

{{-- ===== REJECT MODAL ===== --}}
<div id="reject-modal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-bold text-gray-900">Tolak Pembayaran</h3>
            <button onclick="document.getElementById('reject-modal').classList.add('hidden')"
                    class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100 text-gray-400 hover:text-gray-600 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form method="POST" action="{{ route('admin.payments.reject', $payment->id) }}">
            @csrf
            <div class="mb-5">
                <label for="reject_reason" class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Alasan Penolakan <span class="text-red-500">*</span>
                </label>
                <textarea id="reject_reason"
                          name="reject_reason"
                          rows="4"
                          required
                          placeholder="Contoh: Bukti transfer tidak jelas, nama penerima tidak sesuai, dll."
                          class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-red-400/40 focus:border-red-400 transition-all resize-none"></textarea>
                @error('reject_reason')
                    <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>
            <div class="flex gap-3">
                <button type="button"
                        onclick="document.getElementById('reject-modal').classList.add('hidden')"
                        class="flex-1 py-2.5 rounded-xl text-sm font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 transition-colors">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 py-2.5 rounded-xl text-sm font-bold text-white bg-red-600 hover:bg-red-700 transition-colors">
                    Konfirmasi Tolak
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
