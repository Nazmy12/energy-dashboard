<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GamesController;
use App\Http\Middleware\IsAdmin;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/products', [ProductController::class, 'index'])->name('product.index');

Route::get('/report', [ReportController::class, 'index'])->name('report.index');
Route::get('/report/create', [ReportController::class, "create"])->name('report.create');
Route::get('/report/create', [ReportController::class, 'create'])->name('report.create');
Route::post('/report', [ReportController::class, 'store'])->name('report.store');

Route::middleware(['auth', IsAdmin::class])->prefix('admin')->group(function () {
    Route::get('/reports', [ReportController::class, 'adminIndex'])->name('admin.reports.index');
    Route::get('/reports/{id}/edit', [ReportController::class, 'edit'])->name('admin.reports.edit');
    Route::put('/reports/{id}', [ReportController::class, 'update'])->name('admin.reports.update');
    Route::delete('/reports/{id}', [ReportController::class, 'destroy'])->name('admin.reports.destroy');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/games', [GamesController::class, 'index'])->name('games.index');
    Route::post('/games/reset', [GamesController::class, 'reset'])->middleware('admin')->name('games.reset');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/api/chart-data', [ChartController::class, 'getEnergyData']);


require __DIR__ . '/settings.php';
require __DIR__ . '/auth.php';
