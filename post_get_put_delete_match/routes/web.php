<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

//Route::get('userl',[UserController::class,'getmethod']);
//Route::post('userl',[UserController::class,'postmethod']);
//Route::put('userl',[UserController::class,'putmethod']);
//Route::delete('userl',[UserController::class,'deletemethod']);

Route::match(['post','get'],'/userl',[UserController::class,'group1']);
Route::match(['put','delete'],'userl',[UserController::class,'group2']);

Route::view('form','user');