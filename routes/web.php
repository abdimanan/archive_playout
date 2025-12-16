<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', function () {
    return response()->json([
        'status' => 'healthy',
        'message' => 'the new version of archive and playout is deployed API is working',
        'timestamp' => now()->toISOString(),
        'environment' => config('app.env'),
        'Laravel' => app()->version()
    ]);
});