<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\RoutegroupController;

use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
});

Route::view('home', 'home');
Route::view('user', 'home');
Route::view('about', 'about');
Route::view('about/{name}/{age}', 'about');


/// This is route grouping

Route::prefix('student')->group(function(){
    Route::view('/routegroup','routegroup');
    Route::get('/show',[RoutegroupController::class,'show']);
    Route::get('/add',[RoutegroupController::class,'add']);
});

///// This is controller grouping

Route::controller(StudentController::class)->group(function(){
    Route::get('view','view');
    Route::get('add','add');
    Route::get('delete','delete');
    Route::get('input/{name}','input');
});