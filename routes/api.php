<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\VerifyEmailController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/ping', function () {
    return response()->json([
        'app' => 'FullMinus',
        'status' => 'API alive',
    ]);
});

Route::prefix('/v1')->group(function () {

    Route::prefix('/auth')->group(function () {
        // Public routes (no auth required)
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/login', [AuthController::class, 'login']);
        Route::post('/verify-email', [VerifyEmailController::class, 'verify'])->name('verification.verify');
        Route::post('/resend-verification-email', [VerifyEmailController::class, 'resendByEmail']); // No auth needed

        // Protected routes (auth required)
        Route::middleware('auth:sanctum')->group(function () {
            Route::post('/logout', [AuthController::class, 'logout']);
            Route::post('/resend-verification', [VerifyEmailController::class, 'resend']);
        });
    });

});
