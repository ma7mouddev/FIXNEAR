<?php

use App\Http\Controllers\Api\V1\Admin\ReportStatusController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\ReportController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.')->group(function () {
    // Public
    Route::get('/categories', CategoryController::class)->name('categories');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/{report}', [ReportController::class, 'show'])->name('reports.show');
    Route::get('/reports/{report}/updates', [ReportController::class, 'updates'])->name('reports.updates');

    // Guest auth (rate limited)
    Route::post('/auth/register', [AuthController::class, 'register'])
        ->name('auth.register')
        ->middleware('throttle:register');
    Route::post('/auth/login', [AuthController::class, 'login'])
        ->name('auth.login')
        ->middleware('throttle:login');

    // Protected
    Route::middleware(['auth:sanctum', 'throttle:api'])->group(function () {
        Route::post('/auth/logout', [AuthController::class, 'logout'])->name('auth.logout');
        Route::get('/auth/me', [AuthController::class, 'me'])->name('auth.me');

        Route::middleware('throttle:reports-write')->group(function () {
            Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');
            Route::put('/reports/{report}', [ReportController::class, 'update'])->name('reports.update');
            Route::delete('/reports/{report}', [ReportController::class, 'destroy'])->name('reports.destroy');
        });

        Route::patch('/admin/reports/{report}/status', [ReportStatusController::class, 'update'])
            ->name('admin.reports.status')
            ->middleware('throttle:admin-write');
    });
});
