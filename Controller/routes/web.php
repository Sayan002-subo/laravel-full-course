<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('home',[UserController::class,'home']);
Route::get('user',[UserController::class,'getUser']);
Route::get('about',[UserController::class,'whatAbout']);
Route::get('pass/{name}',[UserController::class,'pass']);
Route::get('admin-login',[UserController::class,'adminLogin']);
Route::get('user-about',[UserController::class,'userAbout']);
