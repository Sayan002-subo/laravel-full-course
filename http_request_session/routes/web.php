<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('form','user');
Route::post('user',[UserController::class,'login']);

////All session route
Route::view('login','login');
Route::view('profile','profile');

Route::post('login',[UserController::class,'loginagain']);
Route::get('logout',[UserController::class,'logout']);

////All Flash Session route

Route::view('flashsession','flashsession');
Route::post('flashsession',[UserController::class,'addflashsession']);