<?php

use Illuminate\Support\Facades\Route;
use Modules\Tenant\Http\Controllers\TenantAuthController;
use Modules\Tenant\Http\Controllers\TenantController;

// Route::middleware(['auth', 'verified'])->group(function () {
//     Route::resource('tenants', TenantController::class)->names('tenant');
// });



Route::prefix('tenant')->name('tenant.')->group(function () {
    Route::get('login', [TenantAuthController::class, 'showLogin'])->name('login');
    Route::post('login', [TenantAuthController::class, 'login'])->name('login.post');
    Route::post('logout', [TenantAuthController::class, 'logout'])->name('logout');
});

Route::prefix('tenants')->middleware(['web', 'auth'])->group(function () {
    Route::get('/', [TenantController::class, 'index'])->name('tenants.index');
    Route::get('/create', [TenantController::class, 'create'])->name('tenants.create');
    Route::post('/', [TenantController::class, 'store'])->name('tenants.store');
    Route::get('/{tenant}/edit', [TenantController::class, 'edit'])->name('tenants.edit');
    Route::put('/{tenant}', [TenantController::class, 'update'])->name('tenants.update');
    Route::delete('/{tenant}', [TenantController::class, 'destroy'])->name('tenants.destroy');
});
