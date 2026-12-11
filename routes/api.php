<?php

use App\Http\Controllers\Api\AccountController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CheckoutController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\DebtController;
use App\Http\Controllers\Api\DeviceController;
use App\Http\Controllers\Api\DeviceHistoryController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\OrderTrackingController;
use App\Http\Controllers\Api\Payroll\EmployeeController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\UserController;
use App\Models\Payroll\Employee;
use App\Services\BroadcastEventService;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->group(function(){
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/users', [UserController::class, 'all']);
    
    Route::put('/change-password', [UserController::class, 'changePassword']);

    Route::prefix('/admin')->group(function(){
        //CATEGORIES
        Route::prefix('/categories')->group(function(){
            Route::get('/', [CategoryController::class, 'adminIndex']);
            Route::post('/', [CategoryController::class, 'store']);
            Route::put('/{category}', [CategoryController::class, 'update']);
            Route::delete('/{category}', [CategoryController::class, 'destroy']);
        });

        Route::prefix('products')->group(function () {
            Route::get('/', [ProductController::class, 'adminIndex']);
            Route::post('/', [ProductController::class, 'store']);
            Route::put('/{product}', [ProductController::class, 'update']);
            Route::delete('/{product}', [ProductController::class, 'destroy']);
        });
    });


});
    
Route::post('/login', [AuthController::class, 'login']);

//GUEST ENDPOINTS
Route::prefix('categories')->group(function () {
    Route::get('/', [CategoryController::class, 'index']);
});

Route::prefix('products')->group(function () {
    Route::get('/', [ProductController::class, 'index']);
    Route::get('/{slug}', [ProductController::class, 'show']);
});

Route::prefix('/orders')->group(function(){
    Route::post('/', [CheckoutController::class, 'store'])->middleware('throttle:10,1');
    Route::put('/cancel/{orderNumber}', [CheckoutController::class, 'cancel'])->middleware('throttle:10,1');
    Route::get('/track/{orderNumber}', [OrderTrackingController::class, 'show'])->middleware('throttle:30,1');
    Route::post('/history', [OrderController::class, 'history']);
});


Route::get('/test', function(){
    return response()->json([
        "message" => "success"
    ], 200);
});

Route::get('/test-pusher', function(){
    BroadcastEventService::signal('test');

    return response()->json([
        "message" => "success"
    ], 200);
});