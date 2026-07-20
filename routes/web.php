<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminCertificateController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminPaymentController;
use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminWebPackageController;
use App\Http\Controllers\Admin\AdminWebQuizController;
use App\Http\Controllers\LearningMaterialController;
use App\Http\Controllers\QuizController;
use Illuminate\Support\Facades\Route;

// ===== Root redirect =====
Route::get('/', function () {
    return redirect()->route('admin.login');
});

// ===== Admin Auth (tidak perlu login) =====
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
});

// ===== Admin Panel (perlu login admin) =====
Route::prefix('admin')->name('admin.')->middleware(['web', 'admin'])->group(function () {

    // Redirect /admin ke dashboard
    Route::get('/', fn () => redirect()->route('admin.dashboard'));
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Output Laporan
    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/pdf', [AdminReportController::class, 'exportPdf'])->name('reports.pdf');

    // Paket Kursus
    Route::resource('packages', AdminWebPackageController::class);

    // Manajemen User
    Route::resource('users', AdminUserController::class)->except(['show']);

    // Pembayaran
    Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/{id}', [AdminPaymentController::class, 'show'])->name('payments.show');
    Route::post('/payments/{id}/approve', [AdminPaymentController::class, 'approve'])->name('payments.approve');
    Route::post('/payments/{id}/reject', [AdminPaymentController::class, 'reject'])->name('payments.reject');

    // Pengelolaan Quiz
    Route::get('/packages/{packageId}/quiz', [AdminWebQuizController::class, 'show'])->name('packages.quiz');
    Route::post('/packages/{packageId}/quiz', [AdminWebQuizController::class, 'storeQuiz'])->name('packages.quiz.store');
    Route::delete('/packages/{packageId}/quiz', [AdminWebQuizController::class, 'destroyQuiz'])->name('packages.quiz.destroy');
    Route::post('/quizzes/{quizId}/questions', [AdminWebQuizController::class, 'addQuestion'])->name('quiz.questions.store');
    Route::delete('/quiz-questions/{id}', [AdminWebQuizController::class, 'deleteQuestion'])->name('quiz.questions.destroy');

    // Sertifikat
    Route::get('/certificates', [AdminCertificateController::class, 'index'])->name('certificates.index');
    Route::delete('/certificates/{id}', [AdminCertificateController::class, 'destroy'])->name('certificates.destroy');
});

// ===== Learning Materials (web pengelolaan materi) =====
Route::middleware(['web', 'admin'])->group(function () {
    Route::get('/learning-materials', [LearningMaterialController::class, 'materials'])->name('learning.materials.index');
    Route::get('/learning-materials/create', [LearningMaterialController::class, 'create'])->name('learning.materials.create');
    Route::post('/learning-materials', [LearningMaterialController::class, 'storeWeb'])->name('learning.materials.store');
    Route::get('/learning-materials/{id}/edit', [LearningMaterialController::class, 'editWeb'])->name('learning.materials.edit');
    Route::put('/learning-materials/{id}', [LearningMaterialController::class, 'updateWeb'])->name('learning.materials.update');
    Route::delete('/learning-materials/{id}', [LearningMaterialController::class, 'destroyWeb'])->name('learning.materials.destroy');
});

// ===== Public Certificate View =====
Route::get('/certificates/{attemptId}', [QuizController::class, 'showCertificate'])->name('certificates.show');
Route::get('/certificates/{attemptId}/download', [QuizController::class, 'downloadCertificate'])->name('certificates.download');

