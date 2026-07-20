@extends('layouts.admin')

@section('title', 'Sertifikat Kelulusan Siswa')
@section('page_title', 'Manajemen & Penerbitan Sertifikat')
@section('page_subtitle', 'Daftar sertifikat kelulusan quiz yang diterbitkan untuk siswa')

@section('content')
<div class="space-y-6">

    @if(session('success'))
        <div class="p-4 bg-green-50 border border-green-200 text-green-800 rounded-xl text-sm font-bold flex items-center gap-2 shadow-sm">
            <span>✓</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- STATS BANNER --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl p-5 border border-gray-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Sertifikat Terbit</p>
                <h3 class="text-2xl font-black text-gray-900 mt-0.5">{{ number_format($attempts->count()) }}</h3>
            </div>
            <div class="w-10 h-10 rounded-lg bg-yellow-100 text-yellow-800 flex items-center justify-center font-bold">
                📜
            </div>
        </div>

        <div class="bg-white rounded-xl p-5 border border-gray-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Siswa Lulus Evaluation</p>
                <h3 class="text-2xl font-black text-green-700 mt-0.5">{{ number_format($attempts->where('is_passed', true)->count()) }}</h3>
            </div>
            <div class="w-10 h-10 rounded-lg bg-green-100 text-green-800 flex items-center justify-center font-bold">
                ✓
            </div>
        </div>

        <div class="bg-white rounded-xl p-5 border border-gray-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Rata-rata Nilai Siswa</p>
                <h3 class="text-2xl font-black text-amber-600 mt-0.5">
                    {{ $attempts->count() > 0 ? number_format($attempts->avg('score'), 1) : '0' }}%
                </h3>
            </div>
            <div class="w-10 h-10 rounded-lg bg-amber-100 text-amber-800 flex items-center justify-center font-bold">
                ★
            </div>
        </div>
    </div>

    {{-- TABLE CERTIFICATES --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between bg-gray-50/50">
            <div>
                <h3 class="font-bold text-gray-900 text-base">Daftar Sertifikat Terbit</h3>
                <p class="text-xs text-gray-500">Sertifikat resmi yang diperoleh siswa dari pengerjaan quiz</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-gray-100 text-gray-600 uppercase text-[11px] font-bold tracking-wider border-b border-gray-200">
                        <th class="py-3 px-6">ID Sertifikat</th>
                        <th class="py-3 px-6">Nama Siswa</th>
                        <th class="py-3 px-6">Paket Kursus</th>
                        <th class="py-3 px-6">Nilai Quiz</th>
                        <th class="py-3 px-6">Tanggal Lulus</th>
                        <th class="py-3 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($attempts as $attempt)
                        <tr class="hover:bg-yellow-50/40 transition-colors">
                            <td class="py-3.5 px-6">
                                <span class="font-mono text-xs font-bold text-gray-900 bg-gray-100 px-2 py-1 rounded border border-gray-200">
                                    {{ $attempt->certificate_code ?? ('CERT-' . sprintf('%06d', $attempt->id)) }}
                                </span>
                            </td>
                            <td class="py-3.5 px-6">
                                <div class="font-bold text-gray-900">{{ $attempt->user->name ?? 'User Unknown' }}</div>
                                <div class="text-xs text-gray-500">{{ $attempt->user->email ?? '-' }}</div>
                            </td>
                            <td class="py-3.5 px-6 font-semibold text-gray-700">
                                {{ $attempt->quiz->package->name ?? ($attempt->quiz->title ?? '-') }}
                            </td>
                            <td class="py-3.5 px-6">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-green-100 text-green-800 border border-green-200">
                                    {{ number_format($attempt->score, 0) }}% (Lulus)
                                </span>
                            </td>
                            <td class="py-3.5 px-6 text-xs text-gray-500">
                                {{ $attempt->completed_at ? \Carbon\Carbon::parse($attempt->completed_at)->format('d M Y, H:i') : ($attempt->created_at ? $attempt->created_at->format('d M Y') : '-') }}
                            </td>
                            <td class="py-3.5 px-6 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('certificates.show', $attempt->id) }}" target="_blank"
                                       class="text-xs font-bold text-gray-700 hover:text-amber-600 bg-gray-100 hover:bg-amber-100 px-2.5 py-1.5 rounded-lg border border-gray-200 transition-all">
                                        Lihat Web
                                    </a>

                                    <a href="{{ route('certificates.download', $attempt->id) }}" target="_blank"
                                       class="text-xs font-bold text-white bg-gray-900 hover:bg-black px-2.5 py-1.5 rounded-lg transition-all shadow-sm flex items-center gap-1">
                                        <span>PDF</span>
                                    </a>

                                    <form action="{{ route('admin.certificates.destroy', $attempt->id) }}" method="POST" onsubmit="return confirm('Hapus sertifikat ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-bold text-red-600 hover:text-red-800 bg-red-50 hover:bg-red-100 px-2 py-1.5 rounded-lg border border-red-200 transition-all">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-gray-400">
                                Belum ada sertifikat kelulusan yang diterbitkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
