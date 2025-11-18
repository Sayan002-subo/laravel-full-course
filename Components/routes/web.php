<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('home',[UserController::class,'homeUser']);
Route::get('about',[UserController::class,'aboutUser']);