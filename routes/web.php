<?php

use App\Http\Controllers\Web\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\MyReportController;
use App\Http\Controllers\Web\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

// Keep this static route ahead of every dynamic report route.
Route::get('/reports/create', [ReportController::class, 'create'])
    ->middleware('auth')
    ->name('reports.create');

// Public report browsing.
Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

// Report IDs are numeric, so words such as "create" can never be model-bound.
Route::get('/reports/{report}', [ReportController::class, 'show'])
    ->whereNumber('report')
    ->name('reports.show');

// Guest routes.
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post')->middleware('throttle:login');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post')->middleware('throttle:register');
});

// Authenticated citizen routes.
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/my-reports', MyReportController::class)->name('my-reports');

    Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');
    Route::get('/reports/{report}/edit', [ReportController::class, 'edit'])
        ->whereNumber('report')
        ->name('reports.edit');
    Route::put('/reports/{report}', [ReportController::class, 'update'])
        ->whereNumber('report')
        ->name('reports.update');
    Route::delete('/reports/{report}', [ReportController::class, 'destroy'])
        ->whereNumber('report')
        ->name('reports.destroy');
});

// Administrator routes.
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports');
    Route::get('/reports/{report}', [AdminReportController::class, 'show'])
        ->whereNumber('report')
        ->name('reports.show');
});
