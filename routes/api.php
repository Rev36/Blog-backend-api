<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\TempImageController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/blogs',[BlogController::class,'store']);
Route::post('/store',[TempImageController::class,'store']);
Route::get('/list',[BlogController::class,'index']);
Route::get('/show-details/{id}',[BlogController::class,'showDetails']);
Route::put('/update-store/{id}',[BlogController::class,'updateStore']);