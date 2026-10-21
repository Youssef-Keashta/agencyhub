<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('admin')
    ->name('admin.')
    ->group(base_path('routes/admin.php'));

Route::middleware(['auth', 'tenant'])->prefix('{tenant}')->group(function () {
    Route::get('/dashboard', DashboardController::class)
        ->name('tenant.dashboard');

    Route::resource('clients', ClientController::class)
        ->names('tenant.clients');

    Route::resource('campaigns', CampaignController::class)
        ->names('tenant.campaigns');
});

Route::middleware(['auth', 'tenant', 'owner'])->prefix('{tenant}')->group(function () {
    Route::get('/members', [MemberController::class, 'index'])
        ->name('tenant.members.index');
    
    Route::get('/members/create', [MemberController::class, 'create'])
        ->name('tenant.members.create');

    Route::post('/members', [MemberController::class, 'store'])
        ->name('tenant.members.store');
        
    Route::delete('/members/{member}', [MemberController::class, 'destroy'])
        ->name('tenant.members.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


require __DIR__.'/auth.php';
