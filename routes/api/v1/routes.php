<?php

use App\Http\Controllers\Api\V1\LibreSpeedController;
use App\Http\Controllers\Api\V1\ResultsController;
use App\Http\Controllers\Api\V1\SpeedtestController;
use App\Http\Controllers\Api\V1\StatsController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::get('/results', [ResultsController::class, 'list'])
        ->name('results.list');

    Route::get('/results/latest', [ResultsController::class, 'latest'])
        ->name('results.latest');

    Route::get('/results/{id}', [ResultsController::class, 'show'])
        ->name('results.show');

    Route::post('/speedtests/run', SpeedtestController::class)
        ->name('speedtests.run');

    Route::get('/librespeed/list-servers', LibreSpeedController::class)
        ->name('librespeed.list-servers');

    Route::get('/ookla/list-servers', LibreSpeedController::class)
        ->name('ookla.list-servers');

    Route::get('/stats', StatsController::class)
        ->name('stats.aggregated');
});
