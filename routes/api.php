<?php

use App\Http\Controllers\Api\DownloadController;
use App\Http\Controllers\Api\ProbeController;
use Illuminate\Support\Facades\Route;

Route::post('/probe', ProbeController::class)->middleware('throttle:probe');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::post('/downloads', [DownloadController::class, 'store'])->middleware('throttle:downloads');
    Route::get('/downloads/{download}', [DownloadController::class, 'show'])->middleware('throttle:status');
    Route::delete('/downloads/{download}', [DownloadController::class, 'destroy'])->middleware('throttle:downloads');
});
