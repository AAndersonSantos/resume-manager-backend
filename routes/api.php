<?php

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/message', function (Request $request) {
    return response()->json([
        'status' => 'success',
        'message' => 'Hello, this is a message from the API!'
    ]);
});

Route::post('/login', [AuthController::class, 'login']);