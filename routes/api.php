<?php

use App\Http\Controllers\Api\ActivityLogController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\DeviceController;
use App\Http\Controllers\Api\TicketController;
use App\Support\ApiResponse;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:api')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);

        Route::get('/tickets/{ticket}/history', [TicketController::class, 'history']);
        Route::apiResource('tickets', TicketController::class);

        Route::get('/devices', [DeviceController::class, 'index']);
        Route::post('/devices', [DeviceController::class, 'store']);
        Route::post('/devices/assign', [DeviceController::class, 'assign']);

        Route::get('/activity-logs', [ActivityLogController::class, 'index']);
        Route::get('/dashboard/metrics', [DashboardController::class, 'metrics']);

        Route::post('/debug/error', function () {
            abort_unless(app()->environment('local'), 404);

            throw new \RuntimeException('Error interno de prueba para monitoreo.');
        });
    });
});

Route::fallback(fn () => ApiResponse::error('Ruta no encontrada.', 404));
