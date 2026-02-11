<?php
// routes/api.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WaterQualityController;

Route::prefix('water-quality')->group(function () {
    Route::get('/latest', [WaterQualityController::class, 'getLatestData']);
    Route::get('/historical', [WaterQualityController::class, 'getHistoricalData']);
    Route::get('/averages', [WaterQualityController::class, 'getAverages']);
    Route::post('/store', [WaterQualityController::class, 'storeSensorData']);
});