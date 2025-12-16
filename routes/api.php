<?php

use App\Http\Controllers\ChannelContentController;
use App\Http\Controllers\ChannelController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\SeriesController;
use App\Http\Controllers\ShowController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/healthy', function () {
    return response()->json([
        'status' => 'healthy',
        'message' => 'the new version of archive and playout is deployed API is working',
        'timestamp' => now()->toISOString(),
        'environment' => config('app.env'),
        'Laravel' => app()->version(),
    ]);
});

Route::get('/', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('channels', ChannelController::class);
Route::apiResource('movies', MovieController::class);
Route::apiResource('shows', ShowController::class);
Route::apiResource('series', SeriesController::class);
Route::apiResource('channel-contents', ChannelContentController::class);
