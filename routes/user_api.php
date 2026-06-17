<?php


use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\GlobalController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;


Route::get('health', [GLobalController::class, 'health']);

//AuthController
Route::post('auth/login', [AuthController::class, 'login'])->middleware('throttle:login');
Route::post('auth/register', [AuthController::class, 'register'])->middleware('throttle:register');
Route::post('auth/refresh', [AuthController::class, 'refresh']);

Route::middleware('auth:user_api')->group(function () {
    //AuthController
    Route::get('', [AuthController::class, 'getMe']);
    Route::post('', [AuthController::class, 'updateMe']);
    Route::post('auth/revoke', [AuthController::class, 'revoke']);
    Route::post('auth/change-password', [AuthController::class, 'changePassword']);

    Route::apiResource('categories', CategoryController::class);
    Route::apiResource('customers', CustomerController::class);
    Route::apiResource('products', ProductController::class);
    Route::apiResource('purchases', PurchaseController::class);
    Route::apiResource('stock-movements', StockMovementController::class);
    Route::apiResource('suppliers', SupplierController::class);
    Route::apiResource('transactions', TransactionController::class);
});

Route::middleware('client.app')->group(function () {

    Route::get('/test-middleware', function () {
        return response()->json([
            'message' => 'Middleware passed'
        ]);
    });

});


