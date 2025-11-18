<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

use App\Http\Middleware\AgeCheckAgain;
use App\Http\Middleware\CountryCheckAgain;

Route::get('/', function () {
    return view('welcome');
});

//Route::view('about','about')->middleware('check1');

Route::get('home', [UserController::class,'home']);


///// Middleware via app then Route

Route::middleware('check1')->group(function(){
    Route::view('middle', 'middle');
    Route::view('about', 'about');
    Route::view('contact', 'contact');
    Route::view('list', 'list');
});

/////Middleware to Route direct

Route::view('motor','motor')->middleware([AgeCheckAgain::class,CountryCheckAgain::class]);
Route::view('gari','gari')->middleware(AgeCheckAgain::class);