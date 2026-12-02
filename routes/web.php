<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CocController; 
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CtplIssuanceController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

// Administrator Only: Dashboard at COC Management
Route::middleware(['auth', 'verified', 'can:admin'])->group(function () {
    // Dashboard Route
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // COC Management Route
    Route::get('/coc-management', [CocController::class, 'index'])->name('coc.index');
    Route::post('/coc-management', [CocController::class, 'store'])->name('coc.store');
    Route::get('/check-coc-availability', [CocController::class, 'checkAvailability'])->name('coc.checkAvailability');
    Route::delete('/coc-management/delete-series', [CocController::class, 'deleteSeries'])->name('coc.destroySeries');
});

// Administrator & Encoder: CTPL Issuance at Transaction Logs
Route::middleware(['auth', 'verified'])->group(function () {
    // CTPL Route & APIs
    Route::get('/ctpl-issuance', [CtplIssuanceController::class, 'create'])->name('ctpl.issuance');
    Route::post('/ctpl-issuance', [CtplIssuanceController::class, 'store'])->name('ctpl.issuance.store');
    Route::get('/api/municipalities/{provinceId}', [CtplIssuanceController::class, 'getMunicipalities']);
    Route::get('/api/barangays/{municipalityId}', [CtplIssuanceController::class, 'getBarangays']);
    Route::get('/api/search-vehicle', [CtplIssuanceController::class, 'searchVehicle']);
    Route::get('/api/validate-coc', [CtplIssuanceController::class, 'validateCoc']);
    Route::get('/api/validate-policy', [CtplIssuanceController::class, 'validatePolicy']);
    Route::get('/api/validate-or', [CtplIssuanceController::class, 'validateOr']);

    // Transaction Logs Routes & Modal Update Route
    Route::get('/transaction-logs', [CtplIssuanceController::class, 'logs'])->name('ctpl.logs');
    Route::get('/ctpl-issuance/{id}/result', [CtplIssuanceController::class, 'showResult'])->name('ctpl.show');
    
    // Ruta para i-save ang mga binago sa modal (PUT method)
    Route::put('/transaction-logs/{transaction_id}', [CtplIssuanceController::class, 'updateLog'])->name('transaction-logs.update');
    Route::put('/transaction-logs/{transaction_id}/cancel', [CtplIssuanceController::class, 'cancelLog'])->name('transaction-logs.cancel');
});

// Pangkat ng mga Routes para sa Profile Management (Auth lamang)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';