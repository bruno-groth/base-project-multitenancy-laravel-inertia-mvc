<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\UserController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin'       => Route::has('login'),
        'canRegister'    => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion'     => PHP_VERSION,
    ]);
});

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Users (tenant-scoped)
    Route::resource('users', UserController::class)->except(['show']);

    // ─── Example resource (Posts) — replace with your own domain models ───
    Route::resource('posts', PostController::class);

    // ─── Module-gated routes ───────────────────────────────────────────────
    // Route::middleware('module:analytics')->group(function () {
    //     Route::get('analytics', AnalyticsController::class)->name('analytics.index');
    // });

    // ─── Admin routes (SaaS owner only — super-admin) ─────────────────────
    Route::prefix('admin')->name('admin.')->middleware('permission:manage-tenants')->group(function () {
        Route::get('dashboard', [\App\Http\Controllers\AdminDashboardController::class, '__invoke'])->name('dashboard');
        Route::resource('tenants', TenantController::class)->except(['show']);
    });
});

require __DIR__.'/auth.php';
