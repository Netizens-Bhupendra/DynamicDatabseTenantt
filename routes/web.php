<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Tenant\TenantController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Modules\Tenant\Http\Controllers\TenantAuthController;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('tenants')->middleware([])->group(function () {
    Route::get('/', [TenantController::class, 'index'])->name('tenants.index');
    Route::get('/create', [TenantController::class, 'create'])->name('tenants.create');
    Route::post('/', [TenantController::class, 'store'])->name('tenants.store');
});

// Route::prefix('tenant')->name('tenant.')->group(function () {
//     Route::get('login', [TenantAuthController::class, 'showLogin'])->name('login');
//     Route::post('login', [TenantAuthController::class, 'login'])->name('login.post');
//     Route::post('logout', [TenantAuthController::class, 'logout'])->name('logout');
// });

require __DIR__.'/auth.php';
