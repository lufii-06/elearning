<?php

namespace Database\Seeders;

use App\Models\Package;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use Illuminate\Database\Seeder;

class QuizSeeder extends Seeder
{
    public function run(): void
    {
        // Temukan paket Speak & Shine
        $package = Package::where('name', 'speak-and-shine')->first();

        if ($package) {
            // Buat Quiz
            $quiz = Quiz::updateOrCreate(
                ['package_id' => $package->id],
                [
                    'title' => 'Ujian Akhir Speak & Shine',
                    'description' => 'Evaluasi kemampuan public speaking dan first impression Anda.',
                    'passing_score' => 70,
                ]
            );

            // Buat Soal 1
            QuizQuestion::updateOrCreate(
                [
                    'quiz_id' => $quiz->id,
                    'question' => 'Apa kunci utama dalam membangun first impression saat public speaking?',
                ],
                [
                    'option_a' => 'Membaca teks secara lengkap sepanjang waktu',
                    'option_b' => 'Kontak mata, postur tegak, dan senyuman tulus',
                    'option_c' => 'Berbicara secepat mungkin agar cepat selesai',
                    'option_d' => 'Mengabaikan audiens dan fokus pada slide presentasi',
                    'correct_answer' => 'b',
                    'sort_order' => 1,
                ]
            );

            // Buat Soal 2
            QuizQuestion::updateOrCreate(
                [
                    'quiz_id' => $quiz->id,
                    'question' => 'Bagaimana cara terbaik mengatasi demam panggung sebelum mulai presentasi?',
                ],
                [
                    'option_a' => 'Mengkonsumsi kafein berlebihan agar tetap terjaga',
                    'option_b' => 'Melakukan teknik pernapasan dalam (deep breathing) dan visualisasi positif',
                    'option_c' => 'Menghindari interaksi dengan siapa pun sebelum presentasi',
                    'option_d' => 'Membaca ulang seluruh teks presentasi dengan panik',
                    'correct_answer' => 'b',
                    'sort_order' => 2,
                ]
            );

            // Buat Soal 3
            QuizQuestion::updateOrCreate(
                [
                    'quiz_id' => $quiz->id,
                    'question' => 'Apa fungsi utama dari gestur tubuh (body language) saat berbicara di depan umum?',
                ],
                [
                    'option_a' => 'Mengalihkan perhatian audiens dari materi yang kurang dikuasai',
                    'option_b' => 'Memperkuat pesan verbal dan membangun koneksi visual dengan audiens',
                    'option_c' => 'Menunjukkan bahwa pembicara sedang merasa sangat tegang',
                    'option_d' => 'Membuat audiens terkesima dengan gerakan yang berlebihan',
                    'correct_answer' => 'b',
                    'sort_order' => 3,
                ]
            );

            // Seed a dummy successful attempt for testing certificates
            $user = \App\Models\User::where('email', 'test@example.com')->first();
            if ($user) {
                \App\Models\QuizAttempt::updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'quiz_id' => $quiz->id,
                    ],
                    [
                        'score' => 100,
                        'passed' => true,
                        'answers' => [
                            '1' => 'b',
                            '2' => 'b',
                            '3' => 'b',
                        ],
                    ]
                );
            }
        }
    }
}
