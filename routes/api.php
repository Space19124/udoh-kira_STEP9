<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\AuthController;

//認証ルート
Route::post('/login',[AuthController::class,'login']);

//認証が必要なルート　(auth:sanctumミドルウェアで保護)
Route::middleware('auth:sanctum')->group(function(){
    Route::post('/purchase',[ProductsController::class,'purchase']);
});