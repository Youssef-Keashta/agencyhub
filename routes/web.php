<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CampaignController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'tenant'])->prefix('{tenant}')->group(function () {
    Route::get('/dashboard', DashboardController::class)
        ->name('tenant.dashboard');

    Route::resource('clients', ClientController::class)
        ->names('tenant.clients');

    Route::resource('campaigns', CampaignController::class)
        ->names('tenant.campaigns');
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


require __DIR__.'/auth.php';
