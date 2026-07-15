<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    /**
     * Ambil Soal Quiz berdasarkan packageId.
     * GET /api/packages/{packageId}/quiz
     */
    public function show(int $packageId): JsonResponse
    {
        $quiz = Quiz::with('questions')->where('package_id', $packageId)->first();

        if (!$quiz) {
            return response()->json([
                'success' => false,
                'message' => 'Quiz tidak ditemukan untuk paket ini.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $quiz->id,
                'title' => $quiz->title,
                'description' => $quiz->description,
                'passing_score' => $quiz->passing_score,
                'questions' => $quiz->questions->map(function ($q) {
                    return [
                        'id' => $q->id,
                        'question' => $q->question,
                        'options' => [
                            'a' => $q->option_a,
                            'b' => $q->option_b,
                            'c' => $q->option_c,
                            'd' => $q->option_d,
                        ],
                    ];
                })
            ]
        ]);
    }

    /**
     * Kirim Jawaban dan Hitung Nilai.
     * POST /api/quizzes/{quizId}/submit
     */
    public function submit(Request $request, int $quizId): JsonResponse
    {
        $quiz = Quiz::with('questions')->findOrFail($quizId);
        $answers = $request->input('answers', []);
        $userId = $request->user()?->id ?? $request->input('user_id');

        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'User ID diperlukan.'
            ], 400);
        }

        $correct = 0;
        $total = $quiz->questions->count();

        foreach ($quiz->questions as $question) {
            $userAnswer = $answers[$question->id] ?? null;
            if ($userAnswer && strtolower($userAnswer) === strtolower($question->correct_answer)) {
                $correct++;
            }
        }

        $score = $total > 0 ? round(($correct / $total) * 100) : 0;
        $passed = $score >= $quiz->passing_score;

        $attempt = QuizAttempt::create([
            'user_id' => $userId,
            'quiz_id' => $quiz->id,
            'score' => $score,
            'passed' => $passed,
            'answers' => $answers,
        ]);

        return response()->json([
            'success' => true,
            'data' => [
                'attempt_id' => $attempt->id,
                'score' => $score,
                'passed' => $passed,
                'correct' => $correct,
                'total' => $total,
                'passing_score' => $quiz->passing_score,
            ],
            'message' => $passed ? 'Selamat! Anda lulus quiz!' : 'Belum lulus. Coba lagi!',
        ]);
    }

    /**
     * Riwayat Ujian user.
     * GET /api/attempts
     */
    public function myAttempts(Request $request): JsonResponse
    {
        $userId = $request->user()?->id ?? $request->input('user_id');

        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'User ID diperlukan.'
            ], 400);
        }

        $attempts = QuizAttempt::with('quiz.package:id,name,display_name')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $attempts
        ]);
    }

    /**
     * Tampilkan Sertifikat Kelulusan.
     * GET /certificates/{attemptId}
     */
    public function showCertificate(int $attemptId)
    {
        $attempt = QuizAttempt::with(['user', 'quiz.package'])->findOrFail($attemptId);

        if (!$attempt->passed) {
            abort(403, 'Anda belum lulus ujian untuk mendapatkan sertifikat ini.');
        }

        return view('certificate.show', compact('attempt'));
    }
}
