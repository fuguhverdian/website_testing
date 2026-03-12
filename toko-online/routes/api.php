<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\OrderController;

Route::apiResource('orders', OrderController::class);



Route::get('/test', function () {
    return response()->json([
        'message' => 'API works'
    ]);
});