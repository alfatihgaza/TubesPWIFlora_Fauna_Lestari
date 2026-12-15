<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UnityApiController;

// Endpoint pengecekan koneksi REST API
Route::get('/test', function () {
    return response()->json([
        'success' => true,
        'message' => 'REST API Laravel 12 Flora & Fauna Lestari berjalan!',
    ], 200);
});

// Autentikasi Unity (Login & Register)
Route::post('/unity/login', [UnityApiController::class, 'login']);
Route::post('/unity/register', [UnityApiController::class, 'register']);

// Endpoint Progres Story & Kuis (Dilindungi Sanctum Token)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/unity/result', [UnityApiController::class, 'storeResult']);
    Route::get('/unity/progress', [UnityApiController::class, 'getUserProgress']);
});