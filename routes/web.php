<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminPaymentController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminWebPackageController;
use App\Http\Controllers\LearningMaterialController;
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

    // Redirect /admin ke packages
    Route::get('/', fn () => redirect()->route('admin.packages.index'));

    // Paket Kursus
    Route::resource('packages', AdminWebPackageController::class);

    // Manajemen User
    Route::resource('users', AdminUserController::class)->except(['show']);

    // Pembayaran
    Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/{id}', [AdminPaymentController::class, 'show'])->name('payments.show');
    Route::post('/payments/{id}/approve', [AdminPaymentController::class, 'approve'])->name('payments.approve');
    Route::post('/payments/{id}/reject', [AdminPaymentController::class, 'reject'])->name('payments.reject');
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
