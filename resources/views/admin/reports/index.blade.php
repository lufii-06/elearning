@extends('layouts.admin')

@section('title', 'Output Laporan Transaksi')
@section('page_title', 'Output & Cetak Laporan Transaksi')
@section('page_subtitle', 'Rekapitulasi laporan pendapatan dan cetak dokumen PDF resmi')

@section('content')
<div class="space-y-6">

    {{-- ===== FILTER BAR ===== --}}
    <div class="bg-white rounded-xl p-5 border border-gray-200 shadow-sm">
        <form method="GET" action="{{ route('admin.reports.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
            
            {{-- Filter Bulan --}}
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Bulan</label>
                <select name="month" class="w-full bg-gray-50 border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-900 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 font-semibold">
                    <option value="all" {{ request('month') == 'all' ? 'selected' : '' }}>-- Semua Bulan --</option>
                    @foreach(range(1, 12) as $m)
                        <option value="{{ sprintf('%02d', $m) }}" {{ request('month', date('m')) == sprintf('%02d', $m) ? 'selected' : '' }}>
                            {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Filter Tahun --}}
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Tahun</label>
                <select name="year" class="w-full bg-gray-50 border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-900 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 font-semibold">
                    @foreach(range(date('Y') - 2, date('Y') + 1) as $y)
                        <option value="{{ $y }}" {{ request('year', date('Y')) == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Filter Paket --}}
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Paket Kursus</label>
                <select name="package_id" class="w-full bg-gray-50 border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-900 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 font-semibold">
                    <option value="all" {{ request('package_id') == 'all' ? 'selected' : '' }}>-- Semua Paket --</option>
                    @foreach($packages as $pkg)
                        <option value="{{ $pkg->id }}" {{ request('package_id') == $pkg->id ? 'selected' : '' }}>
                            {{ $pkg->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Filter Status --}}
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Status Pembayaran</label>
                <select name="status" class="w-full bg-gray-50 border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-900 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 font-semibold">
                    <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>-- Semua Status --</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Disetujui (Approved)</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak (Rejected)</option>
                </select>
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-2">
                <button type="submit" class="w-full bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-black px-4 py-2 rounded-lg text-sm transition-all flex items-center justify-center gap-1.5 shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 01-.659 1.591l-5.432 5.432a2.25 2.25 0 00-.659 1.591v2.927a2.25 2.25 0 01-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 00-.659-1.591L3.659 7.409A2.25 2.25 0 013 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0112 3z"/>
                    </svg>
                    Filter
                </button>

                <a href="{{ route('admin.reports.pdf', request()->all()) }}" target="_blank" class="w-full bg-gray-900 hover:bg-black text-white font-bold px-4 py-2 rounded-lg text-sm transition-all flex items-center justify-center gap-1.5 shadow-sm">
                    <svg class="w-4 h-4 text-yellow-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231a1.125 1.125 0 01-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m0 0a48.1 48.1 0 0115.5 0m-15.5 0V3.375c0-.621.504-1.125 1.125-1.125h11.25c.621 0 1.125.504 1.125 1.125v3.656"/>
                    </svg>
                    Cetak PDF
                </a>
            </div>
        </form>
    </div>

    {{-- ===== SUMMARY BANNER ===== --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl p-4 border border-gray-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase">Total Data Rekap</p>
                <h4 class="text-xl font-black text-gray-900 mt-0.5">{{ number_format($totalCount) }} Transaksi</h4>
            </div>
            <div class="w-10 h-10 rounded-lg bg-gray-100 text-gray-700 flex items-center justify-center font-bold">
                #
            </div>
        </div>

        <div class="bg-white rounded-xl p-4 border border-gray-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase">Disetujui (Approved)</p>
                <h4 class="text-xl font-black text-green-700 mt-0.5">{{ number_format($approvedCount) }} Transaksi</h4>
            </div>
            <div class="w-10 h-10 rounded-lg bg-green-100 text-green-800 flex items-center justify-center font-bold">
                ✓
            </div>
        </div>

        <div class="bg-white rounded-xl p-4 border border-gray-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase">Total Nominal Terverifikasi</p>
                <h4 class="text-xl font-black text-emerald-700 mt-0.5">Rp {{ number_format($totalAmount, 0, ',', '.') }}</h4>
            </div>
            <div class="w-10 h-10 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold">
                Rp
            </div>
        </div>
    </div>

    {{-- ===== TRANSACTIONS TABLE ===== --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between bg-gray-50/50">
            <div>
                <h3 class="font-bold text-gray-900 text-base">Rincian Laporan Transaksi</h3>
                <p class="text-xs text-gray-500">Data hasil filter yang ditampilkan pada laporan</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-gray-100 text-gray-600 uppercase text-[11px] font-bold tracking-wider border-b border-gray-200">
                        <th class="py-3 px-6">No</th>
                        <th class="py-3 px-6">ID TRX</th>
                        <th class="py-3 px-6">Nama User</th>
                        <th class="py-3 px-6">Paket</th>
                        <th class="py-3 px-6">Nominal</th>
                        <th class="py-3 px-6">Metode</th>
                        <th class="py-3 px-6">Tanggal</th>
                        <th class="py-3 px-6">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($payments as $index => $payment)
                        <tr class="hover:bg-yellow-50/40 transition-colors">
                            <td class="py-3.5 px-6 font-bold text-gray-400">{{ $index + 1 }}</td>
                            <td class="py-3.5 px-6 font-bold text-gray-900">#TRX-{{ $payment->id }}</td>
                            <td class="py-3.5 px-6 font-semibold text-gray-800">{{ $payment->user->name ?? 'User Unknown' }}</td>
                            <td class="py-3.5 px-6 text-gray-700 font-semibold">{{ $payment->package->name ?? '-' }}</td>
                            <td class="py-3.5 px-6 font-black text-gray-900">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                            <td class="py-3.5 px-6 text-xs text-gray-600 uppercase font-semibold">{{ $payment->payment_method ?? 'Manual' }}</td>
                            <td class="py-3.5 px-6 text-xs text-gray-500">{{ $payment->created_at ? $payment->created_at->format('d/m/Y H:i') : '-' }}</td>
                            <td class="py-3.5 px-6">
                                @if($payment->status === 'approved')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-green-100 text-green-800 border border-green-200">
                                        Disetujui
                                    </span>
                                @elseif($payment->status === 'rejected')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-red-100 text-red-800 border border-red-200">
                                        Ditolak
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                        Pending
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-gray-400">
                                Tidak ada data laporan transaksi yang sesuai dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
