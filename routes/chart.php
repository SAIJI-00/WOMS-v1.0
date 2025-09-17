<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChartController;

Route::middleware('auth')->group(function () {

    Route::get('/assessment/admin', [ChartController::class, 'getAdminAssessmentStatus']);
    Route::get('/assessment/personnel', [ChartController::class, 'getPesonnelAssessmentStatus']);
    Route::get('/complete-counts-status', [ChartController::class, 'getAssessmentData']);
    Route::get('/account-count', [ChartController::class, 'accountsCounts']);
    Route::get('/selected-services', [ChartController::class, 'displaySelectedServices']);
    Route::get('/evaluation/counts', [ChartController::class, 'fetchEvaluationCounts']);

    
    Route::get('/chart/test', [ChartController::class, 'test']);
});
