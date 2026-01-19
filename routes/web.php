<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ApiController;

// 1. Pages
Route::get('/', [HomeController::class, 'index']);
Route::get('/solar', [HomeController::class, 'solar']);

// 2. API Routes
Route::get('/api/demo-search', [ApiController::class, 'search']);
Route::post('/api/book-car', [ApiController::class, 'book']);
Route::post('/api/send-message', [ApiController::class, 'sendMessage']);
Route::post('/api/ai-chat', [App\Http\Controllers\AiChatController::class, 'chat']);


// 3. Command Center (Admin)
Route::prefix('command-center')->group(function () {
    Route::get('/', [App\Http\Controllers\AdminController::class, 'login']);
    Route::post('/login', [App\Http\Controllers\AdminController::class, 'checkLogin']);
    Route::post('/logout', [App\Http\Controllers\AdminController::class, 'logout']);
    Route::get('/dashboard', [App\Http\Controllers\AdminController::class, 'dashboard']);
});

// 4. Doc Fixer
Route::get('/doc-fixer', [App\Http\Controllers\DocFixerController::class, 'index']);
Route::post('/doc-fixer/upload', [App\Http\Controllers\DocFixerController::class, 'upload'])->name('doc-fixer.upload');
Route::get('/doc-fixer/process', [App\Http\Controllers\DocFixerController::class, 'process'])->name('doc-fixer.process');
Route::get('/doc-fixer/status', [App\Http\Controllers\DocFixerController::class, 'checkStatus'])->name('doc-fixer.status');
Route::get('/doc-fixer/download', [App\Http\Controllers\DocFixerController::class, 'download'])->name('doc-fixer.download');

// 5. OCR (Image to Text)
Route::get('/ocr', [App\Http\Controllers\OcrController::class, 'index']);
Route::post('/ocr/upload', [App\Http\Controllers\OcrController::class, 'upload'])->name('ocr.upload');
Route::get('/ocr/process', [App\Http\Controllers\OcrController::class, 'process'])->name('ocr.process');
Route::get('/ocr/status', [App\Http\Controllers\OcrController::class, 'checkStatus'])->name('ocr.status');
Route::get('/ocr/download', [App\Http\Controllers\OcrController::class, 'download'])->name('ocr.download');

// 6. Music Player (Spotify)
Route::get('/music', [App\Http\Controllers\MusicController::class, 'index'])->name('music.index');
Route::post('/music/search', [App\Http\Controllers\MusicController::class, 'search'])->name('music.search');
