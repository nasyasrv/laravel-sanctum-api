<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\CategoryController;
use App\Http\Controllers\API\AuthenticationController;
use App\Http\Controllers\API\CustomerController;
use App\Http\Controllers\API\WorkerController;

Route::group(['namespace' => 'App\Http\Controllers\API'], function () {

    Route::get('/user', function (Request $request) {
        return $request->user();
    })->middleware('auth:sanctum');

    Route::post('/register', [AuthenticationController::class, 'register'])->name('register');
    Route::post('/login', [AuthenticationController::class, 'login'])->name('login');
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthenticationController::class, 'logout'])->name('logout');

        Route::middleware('role:admin')->prefix('/admin')->name('admin')->group(function () {
            Route::get('/category', [CategoryController::class, 'index']);
            Route::post('/category', [CategoryController::class, 'store']);
            Route::put('/category/{id}', [CategoryController::class,'update']);
            Route::delete('/category/{id}', [CategoryController::class, 'destroy']);

            Route::get('/customer', [CustomerController::class, 'index']);
            Route::post('/customer', [CustomerController::class, 'store']);
            Route::put('/customer/{id}', [CustomerController::class, 'update']);
            Route::delete('/customer/{id}',[CustomerController::class, 'destory']);
        });

        Route::get('/worker', [WorkerController::class, 'index']);
        Route::post('/worker', [WorkerController::class, 'store']);
        Route::put('/worker/{id}', [WorkerController::class, 'update']);
        Route::delete('/worker/{id}', [WorkerController::class, 'destroy']);
    });
});
