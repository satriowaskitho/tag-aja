<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DashboardShopController;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/dashboard/shops', [DashboardShopController::class, 'index']);

    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});
