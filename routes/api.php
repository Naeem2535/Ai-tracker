<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Tracking\EventController;

Route::middleware(\App\Http\Middleware\CorsForTrack::class)->group(function () {
    Route::options('/track', fn () => response('', 204)->header('Access-Control-Allow-Origin', '*')->header('Access-Control-Allow-Methods', 'POST, OPTIONS')->header('Access-Control-Allow-Headers', 'Content-Type, X-Site-Key'));
    Route::post('/track', [EventController::class, 'store']);
});
