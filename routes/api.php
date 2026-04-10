<?php

use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
//Auth
Route::post('register',[AuthController::class,'register']);
Route::post('login',[AuthController::class,'login']);
Route::post('logout',[AuthController::class,'logout'])->middleware('auth:sanctum');
//products

Route::get('product',[ProductController::class,'index']);
Route::get('product/{id}',[ProductController::class,'show']);
Route::post('product',[ProductController::class,'store']);
Route::put('product/{id}',[ProductController::class,'index']);
Route::delete('product/{id}',[ProductController::class,'destroy']);
