<?php

use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\authController;
use App\Models\Order;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/


Route::post('/register',[authController::class,'register']);
Route::post('/login',[authController::class,'login']);
Route::middleware('auth:sanctum')->post('/logout',[authController::class,'logout']);

//product
Route::get('/product',[ProductController::class,'index']);
Route::get('/product/{id}',[ProductController::class,'show']);



Route::middleware('auth:sanctum')->group(function(){
    Route::post('/cart',[CartController::class,'store']);
    Route::get('/cart',[CartController::class,'index']);
    Route::put('/cart/{id}',[CartController::class,'update']);
    Route::delete('/cart/{id}',[CartController::class,'destroy']);

   
    //melakukan checkout
    Route::post('/order/beli',[OrderController::class,'checkout']);
    // melihat order milik pribadi user saja
    Route::get('/order',[OrderController::class,'index']);
    //admin only
    Route::middleware('role:admin')->group(function(){
         //menambah product
        Route::post('/product',[ProductController::class,'store']);
        Route::put('/product/{id}',[ProductController::class,'update']);
        Route::delete('/product/{id}',[ProductController::class,'destroy']);

        //update status order
        Route::put('/order/{id}/status',[OrderController::class,'updateStatus']);
        //melihat semua order
        Route::get('/orders',[OrderController::class,'getAllOrders']);
        //melihat detail order
        Route::get('/order/{id}',[OrderController::class,'show']);
        
        Route::get('/category',[CategoryController::class,'index']);
        Route::get('/category/{id}',[CategoryController::class,'show']);
        Route::post('/category',[CategoryController::class,'store']);
        Route::put('/category/{id}',[CategoryController::class,'update']);
        Route::delete('/category/{id}',[CategoryController::class,'destroy']);
    });
});