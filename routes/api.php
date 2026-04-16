<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;



Route::middleware('throttle:60,1')->group(function () {
    Route::get('/test-speed', [UserController::class, 'testSpeed']);
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
