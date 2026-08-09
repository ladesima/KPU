<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\VotingController;
use App\Http\Controllers\ResultController;

// Home redirect to Voting
Route::get('/', function () {
    return redirect()->route('voting.index');
});

// Tampilan 1: Input & Data Calon
Route::prefix('candidates')->name('candidates.')->group(function () {
    Route::get('/', [CandidateController::class, 'index'])->name('index');
    Route::post('/', [CandidateController::class, 'store'])->name('store');
    Route::delete('/{candidate}', [CandidateController::class, 'destroy'])->name('destroy');

    // Tampilan 4: Pemberian & Acak Nomor Urut
    Route::get('/draw-number', [CandidateController::class, 'drawNumberView'])->name('draw-number');
    Route::post('/assign-random-numbers', [CandidateController::class, 'assignRandomNumbers'])->name('assign-random');
    Route::post('/reset-numbers', [CandidateController::class, 'resetNumbers'])->name('reset-numbers');
});

// Tampilan 2: Bilik Pemilihan (Full Procedure Submission)
Route::prefix('voting')->name('voting.')->group(function () {
    Route::get('/', [VotingController::class, 'index'])->name('index');
    Route::post('/submit', [VotingController::class, 'store'])->name('submit');
});

// Tampilan 3: Hasil Polling Realtime & Charts
Route::prefix('results')->name('results.')->group(function () {
    Route::get('/', [ResultController::class, 'index'])->name('index');
    Route::get('/data', [ResultController::class, 'apiData'])->name('api-data');
});
