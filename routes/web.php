<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\InventoryRequestController;
use App\Http\Controllers\InventoryTransactionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/ 
Route::prefix('/')->middleware(['auth', 'checkuser'])->group(function(){
    Route::get('/', [HomeController::class, 'index']);

    Route::prefix('profile')->group(function(){
        Route::get('/', [ProfileController::class, 'index']);
        Route::get('settings', [ProfileController::class, 'settings']);
        Route::post('update-profile/{id}', [ProfileController::class, 'updateProfile']);
        Route::post('update-settings/{id}', [ProfileController::class, 'updateSettings']);
    });

    Route::prefix('users')->group(function(){
        Route::get('/', [UserController::class, 'index']);
        Route::get('create', [UserController::class, 'create']);
        Route::get('edit/{id}', [UserController::class, 'edit']);
        Route::get('view/{id}', [UserController::class, 'view']);
        Route::post('destroy/{id}', [UserController::class, 'destroy']);
        Route::post('reset-password/{id}', [UserController::class, 'resetPassword']);
        Route::post('update/{id}', [UserController::class, 'update']);
        Route::post('store', [UserController::class, 'store']);
        Route::get('technicians', [UserController::class, 'technicians']);
    });

    Route::prefix('products')->group(function(){
        Route::get('/', [ProductController::class, 'index']);
        Route::get('create', [ProductController::class, 'create']);
        Route::get('edit/{id}', [ProductController::class, 'edit']);
        Route::get('view/{id}', [ProductController::class, 'view']);
        Route::get('destroy/{id}', [ProductController::class, 'destroy']);
        Route::post('update/{id}', [ProductController::class, 'update']);
        Route::post('store', [ProductController::class, 'store']);
    });
});

    Route::prefix('stocks')->group(function(){

        Route::prefix('stocks_in')->group(function(){
            Route::get('/', [InventoryTransactionController::class, 'stock_in_list'])->name('stocks.stocks_in');
            Route::get('create', [InventoryTransactionController::class, 'create_stock_in']);
            Route::post('store', [InventoryTransactionController::class, 'store_stock_in']);
            Route::get('view/{id}', [InventoryTransactionController::class, 'view_stock_in']);
            Route::get('edit/{id}', [InventoryTransactionController::class, 'edit_stock_in']);
            Route::post('update/{id}', [InventoryTransactionController::class, 'update_stock_in']);

        });
       
    });
    
Route::get('/guest', [HomeController::class, 'guest']);
require __DIR__.'/auth.php';

Route::prefix('stocks')->group(function(){
    Route::get('/', [InventoryTransactionController::class, 'stock_out_list']);
    Route::get('create', [InventoryTransactionController::class, 'create_stock_out']);
    Route::get('edit/{id}', [InventoryTransactionController::class, 'edit_stock_out']);
    Route::get('view/{id}', [InventoryTransactionController::class, 'view_stock_out']);
    Route::get('destroy/{id}', [InventoryTransactionController::class, 'destroy']);
    Route::post('update/{id}', [InventoryTransactionController::class, 'update']);
    Route::post('store', [InventoryTransactionController::class, 'store_stock_out']);
    

});