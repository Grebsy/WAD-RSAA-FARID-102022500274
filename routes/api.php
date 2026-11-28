<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MesinApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::name('api.')->group(function () {
    // Tanpa token
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')->name('login');

    Route::apiResource('mesin', MesinApiController::class)
        ->only(['index', 'store', 'show']);

    // Wajib token
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::apiResource('mesin', MesinApiController::class)
            ->only(['update', 'destroy']);
    });
});
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\Api\MesinApiController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

// Route::apiResource('mesin', MesinApiController::class);