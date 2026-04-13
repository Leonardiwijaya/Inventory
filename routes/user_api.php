<?php


use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;


//AuthController
Route::post('auth/register', [AuthController::class, 'register']);
Route::post('auth/login', [AuthController::class, 'login']);

Route::middleware('auth:user_api')->group(function () {
    Route::get('/user', function (Request $request) {
        return 'tes';
    });

    Route::get('/tes', function (Request $request) {
        return 'tes';
    });
});

Route::get('login', function (Request $request) {
    return 'tes';
});

Route::post('/login', function (Request $request) {
    return 'tes2';
});

Route::apiResource('categories', CategoryController::class);
Route::apiResource('products', ProductController::class);


