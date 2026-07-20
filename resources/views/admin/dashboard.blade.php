@extends('layouts.admin')

@section('title', 'Dashboard Rekapitulasi')
@section('page_title', 'Dashboard Analitik & Rekapitulasi')
@section('page_subtitle', 'Ringkasan performa pendapatan, statistik platform, dan transaksi terbaru')

@section('content')
<div class="space-y-6">

    {{-- ===== STATS GRID (4 CARDS) ===== --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        
        {{-- Total Users --}}
        <div class="bg-white rounded-xl p-5 border border-gray-200 shadow-sm flex items-center gap-4 hover:border-yellow-400 transition-all">
            <div class="w-12 h-12 rounded-xl bg-yellow-100 text-yellow-800 flex items-center justify-center flex-shrink-0 font-bold">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total User</p>
                <h3 class="text-2xl font-black text-gray-900 mt-0.5">{{ number_format($totalUsers) }}</h3>
                <p class="text-[11px] text-gray-400 mt-0.5">Siswa terdaftar di platform</p>
            </div>
        </div>

        {{-- Pending Payments --}}
        <div class="bg-white rounded-xl p-5 border border-gray-200 shadow-sm flex items-center gap-4 hover:border-amber-400 transition-all">
            <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center flex-shrink-0 font-bold">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Pending Konfirmasi</p>
                <h3 class="text-2xl font-black text-amber-600 mt-0.5">{{ number_format($pendingPayments) }}</h3>
                <p class="text-[11px] text-gray-400 mt-0.5">Butuh verifikasi admin</p>
            </div>
        </div>

        {{-- Total Learning Materials --}}
        <div class="bg-white rounded-xl p-5 border border-gray-200 shadow-sm flex items-center gap-4 hover:border-blue-400 transition-all">
            <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-800 flex items-center justify-center flex-shrink-0 font-bold">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Modul Materi</p>
                <h3 class="text-2xl font-black text-gray-900 mt-0.5">{{ number_format($totalMaterials) }}</h3>
                <p class="text-[11px] text-gray-400 mt-0.5">Materi pembelajaran aktif</p>
            </div>
        </div>

        {{-- Total Revenue --}}
        <div class="bg-white rounded-xl p-5 border border-gray-200 shadow-sm flex items-center gap-4 hover:border-emerald-400 transition-all">
            <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center flex-shrink-0 font-bold">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Pendapatan</p>
                <h3 class="text-xl font-black text-emerald-600 mt-0.5">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
                <p class="text-[11px] text-emerald-600 font-semibold mt-0.5">Bulan ini: Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</p>
            </div>
        </div>

    </div>

    {{-- ===== CHARTS ROW ===== --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        {{-- Line Chart: Monthly Revenue --}}
        <div class="lg:col-span-2 bg-white rounded-xl p-6 border border-gray-200 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="font-bold text-gray-900 text-base">Tren Rekapitulasi Pendapatan</h3>
                    <p class="text-xs text-gray-500">Omset penjualan paket kursus tahun {{ date('Y') }}</p>
                </div>
                <span class="px-2.5 py-1 text-xs font-bold bg-amber-100 text-amber-800 rounded-lg">
                    Tahun {{ date('Y') }}
                </span>
            </div>
            <div class="h-64 relative">
                <canvas id="monthlyRevenueChart"></canvas>
            </div>
        </div>

        {{-- Doughnut Chart: Package Distribution --}}
        <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="font-bold text-gray-900 text-base">Omset Per Paket</h3>
                    <p class="text-xs text-gray-500">Proporsi pendapatan paket</p>
                </div>
            </div>
            <div class="h-64 relative flex items-center justify-center">
                <canvas id="packageRevenueChart"></canvas>
            </div>
        </div>

    </div>

    {{-- ===== RECENT TRANSACTIONS TABLE ===== --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between bg-gray-50/50">
            <div>
                <h3 class="font-bold text-gray-900 text-base">History 7 Transaksi Pembayaran Terbaru</h3>
                <p class="text-xs text-gray-500">Status transaksi terbaru yang masuk ke platform</p>
            </div>
            <a href="{{ route('admin.payments.index') }}" class="text-xs font-bold text-amber-700 hover:text-amber-800 bg-amber-100 hover:bg-amber-200 px-3 py-1.5 rounded-lg transition-all">
                Lihat Semua Transaksi &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-gray-100 text-gray-600 uppercase text-[11px] font-bold tracking-wider border-b border-gray-200">
                        <th class="py-3 px-6">ID / User</th>
                        <th class="py-3 px-6">Paket Kursus</th>
                        <th class="py-3 px-6">Nominal</th>
                        <th class="py-3 px-6">Metode</th>
                        <th class="py-3 px-6">Tanggal</th>
                        <th class="py-3 px-6">Status</th>
                        <th class="py-3 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($recentPayments as $payment)
                        <tr class="hover:bg-yellow-50/40 transition-colors">
                            <td class="py-3.5 px-6">
                                <div class="font-bold text-gray-900">#TRX-{{ $payment->id }}</div>
                                <div class="text-xs text-gray-500">{{ $payment->user->name ?? 'User Unknown' }}</div>
                            </td>
                            <td class="py-3.5 px-6 font-semibold text-gray-700">
                                {{ $payment->package->name ?? '-' }}
                            </td>
                            <td class="py-3.5 px-6 font-black text-gray-900">
                                Rp {{ number_format($payment->amount, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-6 text-xs text-gray-600 uppercase font-semibold">
                                {{ $payment->payment_method ?? 'Manual' }}
                            </td>
                            <td class="py-3.5 px-6 text-xs text-gray-500">
                                {{ $payment->created_at ? $payment->created_at->format('d M Y, H:i') : '-' }}
                            </td>
                            <td class="py-3.5 px-6">
                                @if($payment->status === 'approved')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-green-100 text-green-800 border border-green-200">
                                        ✓ Disetujui
                                    </span>
                                @elseif($payment->status === 'rejected')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-red-100 text-red-800 border border-red-200">
                                        ✕ Ditolak
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                        ⏱ Pending
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-6 text-right">
                                <a href="{{ route('admin.payments.show', $payment->id) }}" class="inline-flex items-center text-xs font-bold text-gray-700 hover:text-amber-600 bg-gray-100 hover:bg-amber-100 px-2.5 py-1.5 rounded-lg border border-gray-200 transition-all">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-gray-400">
                                Belum ada riwayat transaksi pembayaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- ===== CHART.JS SCRIPTS ===== --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const monthlyLabels = @json($monthlyRevenueChart['labels']);
        const monthlyData = @json($monthlyRevenueChart['data']);

        const packageLabels = @json($packageRevenueChart['labels']);
        const packageData = @json($packageRevenueChart['data']);

        // 1. Line Chart Monthly Revenue
        const ctxMonthly = document.getElementById('monthlyRevenueChart').getContext('2d');
        new Chart(ctxMonthly, {
            type: 'line',
            data: {
                labels: monthlyLabels,
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: monthlyData,
                    borderColor: '#f59e0b',
                    backgroundColor: 'rgba(245, 158, 11, 0.12)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.35,
                    pointBackgroundColor: '#d97706',
                    pointRadius: 4,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let value = context.raw || 0;
                                return ' Pendapatan: Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { color: '#f3f4f6' },
                        ticks: { color: '#6b7280', font: { size: 11 } }
                    },
                    y: {
                        grid: { color: '#f3f4f6' },
                        ticks: {
                            color: '#6b7280',
                            font: { size: 11 },
                            callback: function(value) {
                                return 'Rp ' + (value / 1000).toLocaleString('id-ID') + 'k';
                            }
                        }
                    }
                }
            }
        });

        // 2. Doughnut Chart Package Revenue
        const ctxPackage = document.getElementById('packageRevenueChart').getContext('2d');
        new Chart(ctxPackage, {
            type: 'doughnut',
            data: {
                labels: packageLabels,
                datasets: [{
                    data: packageData,
                    backgroundColor: [
                        '#f59e0b',
                        '#3b82f6',
                        '#10b981',
                        '#8b5cf6',
                        '#ec4899',
                        '#64748b'
                    ],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: '#4b5563', font: { size: 11 } }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.label || '';
                                let value = context.raw || 0;
                                return label + ': Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });
    });
</script>
@endsection
