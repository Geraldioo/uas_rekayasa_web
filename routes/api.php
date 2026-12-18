<?php

use App\Http\Controllers\Api\V1;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('/login', [V1\AuthController::class, 'login'])->middleware('throttle:5,1');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [V1\AuthController::class, 'logout']);

        Route::get('/events', [V1\EventController::class, 'index']);
        Route::get('/events/{event}', [V1\EventController::class, 'show']);
        Route::get('/pendaftaran', [V1\PendaftaranController::class, 'index']);

        Route::middleware('role:admin')->group(function () {
            Route::get('/ringkasan', V1\RingkasanController::class);
            Route::post('/events', [V1\EventController::class, 'store']);
            Route::put('/events/{event}', [V1\EventController::class, 'update']);
            Route::delete('/events/{event}', [V1\EventController::class, 'destroy']);
        });

        Route::post('/events/{event}/daftar', [V1\EventController::class, 'daftar'])->middleware('role:peserta');
    });
});
