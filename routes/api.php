<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\v1\LoginController;
use App\Http\Controllers\api\v1\SellerController;
use App\Http\Controllers\api\v1\ProductController;

Route::prefix('v1')->group(function () {

    Route::post('/login', [LoginController::class, 'login']);

     Route::middleware(['auth:sanctum', 'role:admin,seller'])->group(function () {
        Route::post('/product/create', [ProductController::class, 'store']);
        Route::get('/product/list', [ProductController::class, 'index']);
        Route::delete('/product/delete/{id}', [ProductController::class, 'destroy']);
        Route::get('/product/view/{id}/pdf', [ProductController::class, 'viewPdf']);
    });


    Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
        Route::post('/seller/create', [SellerController::class, 'store']);
        Route::get('/seller/list', [SellerController::class, 'index']);
    });




});
