<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ApiListingController;
use App\Http\Controllers\Api\ApiCategoryController;
use App\Http\Controllers\Api\ApiAuthController;

Route::post('/auth/register', [ApiAuthController::class, 'register']);
Route::post('/auth/login', [ApiAuthController::class, 'login']);

Route::get('/listings', [ApiListingController::class, 'index']);
Route::get('/listings/{slug}', [ApiListingController::class, 'show']);
Route::get('/categories', [ApiCategoryController::class, 'index']);
Route::get('/categories/{slug}/listings', [ApiCategoryController::class, 'listings']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [ApiAuthController::class, 'logout']);
    Route::post('/listings', [ApiListingController::class, 'store']);
    Route::put('/listings/{id}', [ApiListingController::class, 'update']);
    Route::delete('/listings/{id}', [ApiListingController::class, 'destroy']);
});