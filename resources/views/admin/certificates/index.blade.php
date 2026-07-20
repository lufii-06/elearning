@extends('layouts.admin')

@section('title', 'Sertifikat Kelulusan')
@section('page_title', 'Sertifikat Kelulusan')
@section('page_subtitle', 'Kelola sertifikat kelulusan yang telah diperoleh siswa.')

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

{{-- Search and Actions --}}
<div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <form method="GET" action="{{ route('admin.certificates.index') }}" class="w-full md:max-w-md">
        <div class="relative">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </span>
            <input type="text" 
                   name="search" 
                   value="{{ $search }}"
                   placeholder="Cari nama siswa atau paket kursus..." 
                   class="w-full pl-9 pr-4 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-green-600/20 focus:border-green-600 bg-white">
        </div>
    </form>
</div>

{{-- Main Container --}}
<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
    @if($certificates->isEmpty())
        <div class="flex flex-col items-center justify-center py-16 text-center">
            <div class="w-16 h-16 rounded-2xl bg-gray-100 flex items-center justify-center mb-4">
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <p class="text-sm font-semibold text-gray-700">Belum ada data sertifikat kelulusan</p>
            @if(!empty($search))
                <p class="text-xs text-gray-400 mt-1">Coba bersihkan kata pencarian Anda.</p>
                <a href="{{ route('admin.certificates.index') }}" class="mt-4 inline-flex items-center text-xs font-semibold text-green-600 hover:text-green-700 bg-green-50 px-3 py-1.5 rounded-lg transition-colors">
                    Reset Pencarian
                </a>
            @endif
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50/60">
                        <th class="text-left text-xs font-bold text-gray-500 uppercase tracking-wider px-6 py-3">No. Sertifikat</th>
                        <th class="text-left text-xs font-bold text-gray-500 uppercase tracking-wider px-4 py-3">Siswa</th>
                        <th class="text-left text-xs font-bold text-gray-500 uppercase tracking-wider px-4 py-3">Paket Kursus</th>
                        <th class="text-left text-xs font-bold text-gray-500 uppercase tracking-wider px-4 py-3 text-center">Nilai Ujian</th>
                        <th class="text-left text-xs font-bold text-gray-500 uppercase tracking-wider px-4 py-3">Tanggal Lulus</th>
                        <th class="text-right text-xs font-bold text-gray-500 uppercase tracking-wider px-6 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($certificates as $certificate)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        {{-- No Sertifikat --}}
                        <td class="px-6 py-4">
                            <span class="font-mono text-xs font-bold text-emerald-800 bg-emerald-50 px-2.5 py-1 rounded-lg">
                                ZEN-{{ str_pad($certificate->id, 6, '0', STR_PAD_LEFT) }}
                            </span>
                        </td>

                        {{-- Siswa --}}
                        <td class="px-4 py-4">
                            <p class="font-semibold text-gray-900 text-sm">{{ $certificate->user->name ?? '—' }}</p>
                            <p class="text-xs text-gray-400">{{ $certificate->user->email ?? '' }}</p>
                        </td>

                        {{-- Paket --}}
                        <td class="px-4 py-4">
                            <p class="font-semibold text-gray-800 text-sm">
                                {{ $certificate->quiz->package->display_name ?? ($certificate->quiz->title ?? '—') }}
                            </p>
                        </td>

                        {{-- Nilai Ujian --}}
                        <td class="px-4 py-4 text-center">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-[#0f2f24]/10 text-[#0f2f24]">
                                {{ $certificate->score }}%
                            </span>
                        </td>

                        {{-- Tanggal Lulus --}}
                        <td class="px-4 py-4 text-xs text-gray-500">
                            {{ $certificate->created_at->format('d M Y') }}<br>
                            <span class="text-gray-400">{{ $certificate->created_at->format('H:i') }} WIB</span>
                        </td>

                        {{-- Aksi --}}
                        <td class="px-6 py-4 text-right">
                            <div class="inline-flex items-center gap-2">
                                {{-- Lihat / Cetak --}}
                                <a href="{{ route('certificates.show', $certificate->id) }}" 
                                   target="_blank"
                                   class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-600 hover:text-emerald-700 bg-emerald-50 hover:bg-emerald-100 px-3 py-1.5 rounded-lg transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                    </svg>
                                    Cetak
                                </a>

                                {{-- Download PDF --}}
                                <a href="{{ route('certificates.download', $certificate->id) }}" 
                                   class="inline-flex items-center gap-1.5 text-xs font-semibold text-blue-600 hover:text-blue-700 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                                    </svg>
                                    PDF
                                </a>

                                {{-- Revoke / Hapus --}}
                                <form action="{{ route('admin.certificates.destroy', $certificate->id) }}" 
                                      method="POST"
                                      class="inline"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus / mencabut sertifikat ini? Siswa harus mengulang kuis untuk mendapatkannya kembali.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center gap-1.5 text-xs font-semibold text-red-600 hover:text-red-700 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg transition-colors cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                        Revoke
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($certificates->hasPages())
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $certificates->links() }}
            </div>
        @endif
    @endif
</div>

@endsection
