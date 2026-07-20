@extends('layouts.admin')

@section('title', 'Kelola Quiz Paket - ' . $package->name)
@section('page_title', 'Pengelolaan Quiz & Evaluasi Paket')
@section('page_subtitle', 'Paket Kursus: ' . $package->name)

@section('content')
<div class="space-y-6">

    {{-- Alert Messages --}}
    @if(session('success'))
        <div class="p-4 bg-green-50 border border-green-200 text-green-800 rounded-xl text-sm font-bold flex items-center justify-between shadow-sm">
            <div class="flex items-center gap-2">
                <span>✓</span>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 bg-red-50 border border-red-200 text-red-800 rounded-xl text-sm font-bold flex items-center justify-between shadow-sm">
            <div class="flex items-center gap-2">
                <span>✕</span>
                <span>{{ session('error') }}</span>
            </div>
        </div>
    @endif

    {{-- ===== TOP CARD: INFO PAKET & METRICS ===== --}}
    <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800 mb-2 border border-amber-200 uppercase tracking-wider">
                Paket #{{ $package->id }}
            </div>
            <h2 class="text-2xl font-black text-gray-900">{{ $package->name }}</h2>
            <p class="text-sm text-gray-500 mt-1">{{ Str::limit($package->description, 100) }}</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.packages.index') }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-lg text-sm transition-all border border-gray-200">
                &larr; Kembali ke Paket
            </a>

            @if($quiz)
                <form action="{{ route('admin.packages.quiz.destroy', $package->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus seluruh Quiz ini beserta semua soalnya?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 bg-red-50 hover:bg-red-100 text-red-700 font-bold rounded-lg text-sm transition-all border border-red-200">
                        Hapus Quiz
                    </button>
                </form>
            @endif
        </div>
    </div>

    {{-- ===== IF QUIZ DOES NOT EXIST: CREATE FORM ===== --}}
    @if(!$quiz)
        <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm">
            <div class="max-w-xl">
                <h3 class="text-lg font-bold text-gray-900 mb-1">Buat Quiz Baru untuk Paket Ini</h3>
                <p class="text-sm text-gray-500 mb-5">Atur judul quiz, deskripsi, dan nilai minimum kelulusan untuk menerbitkan sertifikat.</p>

                <form action="{{ route('admin.packages.quiz.store', $package->id) }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Judul Quiz</label>
                        <input type="text" name="title" required value="Quiz Evaluasi Akhir: {{ $package->name }}"
                               class="w-full bg-gray-50 border border-gray-300 rounded-lg px-3.5 py-2.5 text-sm text-gray-900 font-medium focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Deskripsi Singkat</label>
                        <textarea name="description" rows="2"
                                  class="w-full bg-gray-50 border border-gray-300 rounded-lg px-3.5 py-2.5 text-sm text-gray-900 font-medium focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400">Ujian evaluasi kelulusan materi {{ $package->name }}. Jawablah pertanyaan dengan teliti.</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Passing Grade (Nilai Minimum Lulus %)</label>
                        <input type="number" name="passing_score" required min="1" max="100" value="70"
                               class="w-full bg-gray-50 border border-gray-300 rounded-lg px-3.5 py-2.5 text-sm text-gray-900 font-medium focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400">
                        <p class="text-xs text-gray-500 mt-1">Siswa yang mencapai nilai ini atau lebih akan otomatis mendapatkan sertifikat.</p>
                    </div>

                    <button type="submit" class="w-full bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-black py-2.5 px-4 rounded-lg text-sm shadow-sm transition-all mt-2">
                        + Buat Quiz Sekarang
                    </button>
                </form>
            </div>
        </div>
    @else
        {{-- ===== IF QUIZ EXISTS: DISPLAY QUIZ & QUESTIONS ===== --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- LEFT COLUMN: LIST SOAL --}}
            <div class="lg:col-span-2 space-y-4">
                <div class="bg-white rounded-xl p-5 border border-gray-200 shadow-sm flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-gray-900 text-base">Daftar Pertanyaan & Pilihan Jawaban</h3>
                        <p class="text-xs text-gray-500">Total: {{ $quiz->questions->count() }} Soal Pilihan Ganda</p>
                    </div>
                    <span class="px-3 py-1 bg-amber-100 text-amber-900 rounded-full text-xs font-bold border border-amber-200">
                        Passing Grade: {{ $quiz->passing_score }}%
                    </span>
                </div>

                @forelse($quiz->questions as $index => $q)
                    <div class="bg-white rounded-xl p-5 border border-gray-200 shadow-sm space-y-3 relative group">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-start gap-3">
                                <span class="w-7 h-7 rounded-lg bg-yellow-400 text-gray-900 font-black text-xs flex items-center justify-center flex-shrink-0 mt-0.5">
                                    {{ $index + 1 }}
                                </span>
                                <h4 class="font-bold text-gray-900 text-base leading-snug">{{ $q->question_text }}</h4>
                            </div>

                            <form action="{{ route('admin.quiz.questions.destroy', $q->id) }}" method="POST" onsubmit="return confirm('Hapus pertanyaan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 text-xs font-bold bg-red-50 hover:bg-red-100 px-2.5 py-1 rounded-md transition-all">
                                    Hapus
                                </button>
                            </form>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-2 border-t border-gray-100">
                            <div class="p-2.5 rounded-lg text-xs font-medium border {{ $q->correct_answer === 'a' ? 'bg-green-50 border-green-300 text-green-900 font-bold' : 'bg-gray-50 border-gray-200 text-gray-700' }}">
                                <span class="font-bold">A.</span> {{ $q->option_a }}
                                @if($q->correct_answer === 'a') <span class="float-right text-green-700">✓ Kunci</span> @endif
                            </div>
                            <div class="p-2.5 rounded-lg text-xs font-medium border {{ $q->correct_answer === 'b' ? 'bg-green-50 border-green-300 text-green-900 font-bold' : 'bg-gray-50 border-gray-200 text-gray-700' }}">
                                <span class="font-bold">B.</span> {{ $q->option_b }}
                                @if($q->correct_answer === 'b') <span class="float-right text-green-700">✓ Kunci</span> @endif
                            </div>
                            <div class="p-2.5 rounded-lg text-xs font-medium border {{ $q->correct_answer === 'c' ? 'bg-green-50 border-green-300 text-green-900 font-bold' : 'bg-gray-50 border-gray-200 text-gray-700' }}">
                                <span class="font-bold">C.</span> {{ $q->option_c }}
                                @if($q->correct_answer === 'c') <span class="float-right text-green-700">✓ Kunci</span> @endif
                            </div>
                            <div class="p-2.5 rounded-lg text-xs font-medium border {{ $q->correct_answer === 'd' ? 'bg-green-50 border-green-300 text-green-900 font-bold' : 'bg-gray-50 border-gray-200 text-gray-700' }}">
                                <span class="font-bold">D.</span> {{ $q->option_d }}
                                @if($q->correct_answer === 'd') <span class="float-right text-green-700">✓ Kunci</span> @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-xl p-8 border border-gray-200 text-center text-gray-400">
                        Belum ada pertanyaan pada Quiz ini. Gunakan form di sebelah kanan untuk menambahkan pertanyaan.
                    </div>
                @endforelse
            </div>

            {{-- RIGHT COLUMN: FORM TAMBAH SOAL --}}
            <div>
                <div class="bg-white rounded-xl p-5 border border-gray-200 shadow-sm sticky top-20">
                    <h3 class="font-bold text-gray-900 text-base mb-1">+ Tambah Soal Pilihan Ganda</h3>
                    <p class="text-xs text-gray-500 mb-4">Masukkan pertanyaan beserta 4 pilihan jawaban.</p>

                    <form action="{{ route('admin.quiz.questions.store', $quiz->id) }}" method="POST" class="space-y-3">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Pertanyaan</label>
                            <textarea name="question_text" rows="3" required placeholder="Tuliskan teks pertanyaan..."
                                      class="w-full bg-gray-50 border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-900 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400"></textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Pilihan A</label>
                            <input type="text" name="option_a" required placeholder="Opsi A"
                                   class="w-full bg-gray-50 border border-gray-300 rounded-lg px-3 py-1.5 text-xs text-gray-900 focus:ring-2 focus:ring-yellow-400">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Pilihan B</label>
                            <input type="text" name="option_b" required placeholder="Opsi B"
                                   class="w-full bg-gray-50 border border-gray-300 rounded-lg px-3 py-1.5 text-xs text-gray-900 focus:ring-2 focus:ring-yellow-400">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Pilihan C</label>
                            <input type="text" name="option_c" required placeholder="Opsi C"
                                   class="w-full bg-gray-50 border border-gray-300 rounded-lg px-3 py-1.5 text-xs text-gray-900 focus:ring-2 focus:ring-yellow-400">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Pilihan D</label>
                            <input type="text" name="option_d" required placeholder="Opsi D"
                                   class="w-full bg-gray-50 border border-gray-300 rounded-lg px-3 py-1.5 text-xs text-gray-900 focus:ring-2 focus:ring-yellow-400">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Kunci Jawaban Benar</label>
                            <select name="correct_answer" required class="w-full bg-yellow-50 border border-yellow-400 text-gray-900 font-bold rounded-lg px-3 py-2 text-xs focus:ring-2 focus:ring-yellow-400">
                                <option value="a">A</option>
                                <option value="b">B</option>
                                <option value="c">C</option>
                                <option value="d">D</option>
                            </select>
                        </div>

                        <button type="submit" class="w-full bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-black py-2.5 px-4 rounded-lg text-xs shadow-sm transition-all mt-2">
                            + Simpan Pertanyaan
                        </button>
                    </form>
                </div>
            </div>

        </div>
    @endif

</div>
@endsection
