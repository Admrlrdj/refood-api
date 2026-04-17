<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ReceiverApiController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/receivers', [ReceiverApiController::class, 'index']); // Get all data
Route::get('/chart/receivers', [ReceiverApiController::class, 'getCapacityChart']); // For Chart