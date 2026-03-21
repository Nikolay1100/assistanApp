<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\ChatController;

Route::middleware('throttle:60,1')->prefix('v1')->group(function () {
    Route::post('/chat', [ChatController::class , 'chat']);
    Route::get('/history', [ChatController::class , 'history']);
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
