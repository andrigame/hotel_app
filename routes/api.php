<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('guests', \App\Http\Controllers\Api\GuestController::class);
Route::apiResource('room-types', \App\Http\Controllers\Api\RoomTypeController::class);
