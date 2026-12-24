<?php

use App\Http\Controllers\DownloadFileController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/downloads/{download}/file', DownloadFileController::class)
    ->middleware('signed')
    ->name('downloads.file');
