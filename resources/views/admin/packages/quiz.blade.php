@extends('layouts.admin')

@section('title', 'Kelola Quiz')
@section('page_title', 'Kelola Quiz')
@section('page_subtitle', 'Kelola quiz dan daftar pertanyaan untuk paket: ' . $package->display_name)

@section('header_actions')
    <a href="{{ route('admin.packages.index') }}"
       class="inline-flex items-center gap-2 text-sm font-semibold text-gray-650 hover:text-gray-900 bg-white border border-gray-200 hover:border-gray-300 px-4 py-2 rounded-lg shadow-sm transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
        </svg>
        Kembali
    </a>
@endsection

@section('content')

{{-- Alert status --}}
@if(session('success'))
    <div class="mb-6 flex items-start gap-3 bg-green-50 border border-green-200 text-green-800 rounded-xl px-4 py-3 text-sm font-medium">
        <svg class="w-5 h-5 text-green-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        {{ session('success') }}
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    {{-- Left side: Quiz config form --}}
    <div class="lg:col-span-1 space-y-6">
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden p-6">
            <h3 class="text-base font-black text-gray-900 mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 21l8.904-4.473L21 9l-3.482-3.482M9.813 15.904L5.21 13.75m4.603 2.155l4.07-4.07m-9.48 0L9 4l4.473 8.904M5.21 13.75L3 9l3.482-3.482"/>
                </svg>
                Pengaturan Quiz
            </h3>

            <form method="POST" action="{{ route('admin.packages.quiz.store', $package->id) }}" class="space-y-4">
                @csrf
                <div>
                    <label for="title" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Judul Quiz <span class="text-red-500">*</span></label>
                    <input type="text" name="title" id="title" value="{{ old('title', $quiz->title ?? '') }}"
                           class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-400 @error('title') border-red-500 @enderror"
                           placeholder="Contoh: Ujian Akhir Speak & Shine" required>
                    @error('title')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Deskripsi</label>
                    <textarea name="description" id="description" rows="3"
                              class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-400"
                              placeholder="Keterangan mengenai materi ujian atau waktu pengerjaan...">{{ old('description', $quiz->description ?? '') }}</textarea>
                </div>

                <div>
                    <label for="passing_score" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Nilai Lulus (%) <span class="text-red-500">*</span></label>
                    <input type="number" name="passing_score" id="passing_score" value="{{ old('passing_score', $quiz->passing_score ?? 70) }}" min="1" max="100"
                           class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-400 @error('passing_score') border-red-500 @enderror"
                           required>
                    @error('passing_score')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2 flex flex-col gap-2">
                    <button type="submit" class="w-full inline-flex justify-center items-center gap-2 bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold px-4 py-2 rounded-lg transition-colors shadow-sm">
                        {{ $quiz ? 'Perbarui Quiz' : 'Buat Quiz' }}
                    </button>

                    @if($quiz)
                        <form method="POST" action="{{ route('admin.packages.quiz.destroy', $package->id) }}"
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus seluruh quiz beserta soal-soalnya?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full inline-flex justify-center items-center gap-2 bg-red-50 hover:bg-red-100 text-red-650 text-sm font-semibold px-4 py-2 rounded-lg transition-colors border border-red-200/50">
                                Hapus Quiz
                            </button>
                        </form>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Right side: Question List & Add Question --}}
    <div class="lg:col-span-2 space-y-6">
        @if(!$quiz)
            <div class="bg-amber-50 border border-amber-200 rounded-2xl p-6 text-center text-amber-900 shadow-sm">
                <svg class="w-12 h-12 text-amber-500 mx-auto mb-3" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <p class="font-bold text-base">Quiz belum dibuat</p>
                <p class="text-sm mt-1">Isi formulir "Pengaturan Quiz" di sebelah kiri untuk mulai menambahkan soal ujian.</p>
            </div>
        @else
            {{-- Form Tambah Soal --}}
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
                <h3 class="text-base font-black text-gray-900 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Soal Ujian
                </h3>

                <form method="POST" action="{{ route('admin.quiz.questions.store', $quiz->id) }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="question" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Pertanyaan <span class="text-red-500">*</span></label>
                        <textarea name="question" id="question" rows="3"
                                  class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-400 @error('question') border-red-500 @enderror"
                                  placeholder="Tuliskan pertanyaan di sini..." required>{{ old('question') }}</textarea>
                        @error('question')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="option_a" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Opsi A <span class="text-red-500">*</span></label>
                            <input type="text" name="option_a" id="option_a" value="{{ old('option_a') }}"
                                   class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-400"
                                   required>
                        </div>
                        <div>
                            <label for="option_b" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Opsi B <span class="text-red-500">*</span></label>
                            <input type="text" name="option_b" id="option_b" value="{{ old('option_b') }}"
                                   class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-400"
                                   required>
                        </div>
                        <div>
                            <label for="option_c" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Opsi C <span class="text-red-500">*</span></label>
                            <input type="text" name="option_c" id="option_c" value="{{ old('option_c') }}"
                                   class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-400"
                                   required>
                        </div>
                        <div>
                            <label for="option_d" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Opsi D <span class="text-red-500">*</span></label>
                            <input type="text" name="option_d" id="option_d" value="{{ old('option_d') }}"
                                   class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-400"
                                   required>
                        </div>
                    </div>

                    <div>
                        <label for="correct_answer" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Jawaban Benar <span class="text-red-500">*</span></label>
                        <select name="correct_answer" id="correct_answer"
                                class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-400"
                                required>
                            <option value="">Pilih jawaban benar</option>
                            <option value="a" {{ old('correct_answer') == 'a' ? 'selected' : '' }}>A</option>
                            <option value="b" {{ old('correct_answer') == 'b' ? 'selected' : '' }}>B</option>
                            <option value="c" {{ old('correct_answer') == 'c' ? 'selected' : '' }}>C</option>
                            <option value="d" {{ old('correct_answer') == 'd' ? 'selected' : '' }}>D</option>
                        </select>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full inline-flex justify-center items-center gap-2 bg-green-700 hover:bg-green-800 text-white text-sm font-semibold px-4 py-2 rounded-lg transition-colors shadow-sm">
                            Tambah Soal
                        </button>
                    </div>
                </form>
            </div>

            {{-- Daftar Soal --}}
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
                <h3 class="text-base font-black text-gray-900 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-gray-650" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                    Daftar Soal ({{ $quiz->questions->count() }} Pertanyaan)
                </h3>

                @if($quiz->questions->isEmpty())
                    <div class="text-center py-8 text-gray-400 italic text-sm">
                        Belum ada soal ditambahkan. Silakan tambahkan soal di form atas.
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach($quiz->questions as $question)
                            <div class="p-4 rounded-xl border border-gray-100 bg-[#fbfbfb] hover:bg-gray-50/50 transition-colors flex flex-col md:flex-row justify-between gap-4">
                                <div class="space-y-2 flex-1">
                                    <div class="font-bold text-gray-800 text-sm">
                                        {{ $loop->iteration }}. {{ $question->question }}
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-1 pl-4 text-xs font-semibold text-gray-600">
                                        <div class="{{ $question->correct_answer === 'a' ? 'text-green-700 bg-green-50 px-2 py-0.5 rounded-md inline-block w-fit' : '' }}">
                                            A. {{ $question->option_a }}
                                        </div>
                                        <div class="{{ $question->correct_answer === 'b' ? 'text-green-700 bg-green-50 px-2 py-0.5 rounded-md inline-block w-fit' : '' }}">
                                            B. {{ $question->option_b }}
                                        </div>
                                        <div class="{{ $question->correct_answer === 'c' ? 'text-green-700 bg-green-50 px-2 py-0.5 rounded-md inline-block w-fit' : '' }}">
                                            C. {{ $question->option_c }}
                                        </div>
                                        <div class="{{ $question->correct_answer === 'd' ? 'text-green-700 bg-green-50 px-2 py-0.5 rounded-md inline-block w-fit' : '' }}">
                                            D. {{ $question->option_d }}
                                        </div>
                                    </div>
                                    <div class="pl-4 text-xs font-bold text-amber-700">
                                        Jawaban Benar: {{ strtoupper($question->correct_answer) }}
                                    </div>
                                </div>

                                <div class="flex items-start justify-end flex-shrink-0">
                                    <form method="POST" action="{{ route('admin.quiz.questions.destroy', $question->id) }}"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus soal ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-bold text-red-650 bg-red-50 hover:bg-red-100 hover:text-red-755 px-2.5 py-1 rounded-md transition-colors">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>

@endsection
