<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view("addclgstudent",'add-clgstudent');

Route::post('addclgstudent',[StudentController::class,'student']);

Route::get('addstudentlist',[StudentController::class,'list']);

Route::get('delete/{id}',[StudentController::class,'delete']);

Route::get('edit/{id}',[StudentController::class,'edit']);

Route::put('update/{id}',[StudentController::class,'update']);

Route::get('search',[StudentController::class,'search']);