<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\TopicController;
use App\Http\Controllers\LearningMaterialController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\Api\ReportApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// ===== CRUD Packages =====
Route::get('/packages', [PackageController::class, 'index']);
Route::get('/packages/{id}', [PackageController::class, 'show']);

// ===== Auth =====
Route::post('/register', [UserController::class, 'register']); // registrasi user baru (is_admin = 0)
Route::post('/login', [UserController::class, 'login']);

// ===== CRUD User =====
Route::get('/users', [UserController::class, 'index']);
Route::post('/users', [UserController::class, 'store']);
Route::get('/users/{id}', [UserController::class, 'show']);
Route::put('/users/{id}', [UserController::class, 'update']);
Route::patch('/users/{id}', [UserController::class, 'update']);
Route::delete('/users/{id}', [UserController::class, 'destroy']);

// CRUD Topic
Route::get('/topics', [TopicController::class, 'index']);
Route::get('/topics/{id}', [TopicController::class, 'show']);
Route::post('/topics', [TopicController::class, 'store']);
Route::put('/topics/{id}', [TopicController::class, 'update']);
Route::patch('/topics/{id}', [TopicController::class, 'update']);
Route::delete('/topics/{id}', [TopicController::class, 'destroy']);

// Learning Material by Category
Route::get('/vocabulary-materials', function () {
    return app(LearningMaterialController::class)->byCategory('Vocabulary');
});

Route::get('/grammar-materials', function () {
    return app(LearningMaterialController::class)->byCategory('Grammar');
});

Route::get('/quiz-materials', function () {
    return app(LearningMaterialController::class)->byCategory('Quiz');
});

Route::get('/daily-practice-materials', function () {
    return app(LearningMaterialController::class)->byCategory('Daily Practice');
});

// CRUD Learning Material
Route::get('/learning-materials', [LearningMaterialController::class, 'index']);
Route::get('/learning-materials/categories', [LearningMaterialController::class, 'categories']);
Route::get('/learning-materials/{id}', [LearningMaterialController::class, 'show']);
Route::post('/learning-materials', [LearningMaterialController::class, 'store']);
Route::put('/learning-materials/{id}', [LearningMaterialController::class, 'update']);
Route::patch('/learning-materials/{id}', [LearningMaterialController::class, 'update']);
Route::delete('/learning-materials/{id}', [LearningMaterialController::class, 'destroy']);

// ===== Payments (Flutter) =====
Route::get('/payments', [PaymentController::class, 'index']);
Route::post('/payments', [PaymentController::class, 'store']);
Route::get('/payments/{id}', [PaymentController::class, 'show']);

// Cek akses paket (granted / payment_required / payment_pending)
Route::get('/access-check', [PaymentController::class, 'checkAccess']);

// ===== Quiz & Certificates (Flutter) =====
Route::get('/packages/{packageId}/quiz', [QuizController::class, 'show']);
Route::post('/quizzes/{quizId}/submit', [QuizController::class, 'submit']);
Route::get('/attempts', [QuizController::class, 'myAttempts']);
Route::get('/certificates/{attemptId}/download', [QuizController::class, 'downloadCertificate']);
Route::get('/certificates/{attemptId}/data', [QuizController::class, 'getCertificateData']);

// ===== Reports (Flutter API) =====
Route::get('/reports/summary', [ReportApiController::class, 'summary']);
Route::get('/reports/pdf', [ReportApiController::class, 'downloadPdf']);

