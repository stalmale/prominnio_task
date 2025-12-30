<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\v1\AdminLoginController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');




Route::prefix('v1/admin')->group(function () {
    Route::post('/login', [AdminLoginController::class, 'login']);
});
