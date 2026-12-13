<?php

use App\Http\Controllers\Api\ApiAuthController;
use App\Http\Controllers\Api\CitizenApiController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [ApiAuthController::class, 'register'])->middleware('throttle:10,1');
Route::post('/login', [ApiAuthController::class, 'login'])->middleware('throttle:10,1');

Route::get('/jenis-bencana', [CitizenApiController::class, 'disasterTypes']);
Route::get('/berita', [CitizenApiController::class, 'newsIndex']);
Route::get('/berita/{slug}', [CitizenApiController::class, 'newsShow']);
Route::get('/mitigasi', [CitizenApiController::class, 'mitigationIndex']);
Route::get('/mitigasi/{slug}', [CitizenApiController::class, 'mitigationShow']);

Route::middleware(['auth:sanctum', 'role:masyarakat'])->group(function () {
    Route::get('/me', [ApiAuthController::class, 'me']);
    Route::post('/me', [CitizenApiController::class, 'updateProfile']);
    Route::post('/logout', [ApiAuthController::class, 'logout']);
    Route::get('/laporan', [CitizenApiController::class, 'reportIndex']);
    Route::post('/laporan', [CitizenApiController::class, 'reportStore']);
    Route::get('/laporan/{id}', [CitizenApiController::class, 'reportShow']);
    Route::post('/feedback', [CitizenApiController::class, 'feedbackStore']);
});
