<?php

use App\Http\Controllers\DatabaseController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/process-gemini-data', [DatabaseController::class, 'processDataWithGemini']);
    Route::post('/store-gemini-response', [DatabaseController::class, 'storeGeminiResponse']);
});