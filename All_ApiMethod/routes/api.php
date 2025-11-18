<?php

use App\Http\Controllers\ClgStudentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('clgstudent',[ClgStudentController::class,'list']);

Route::post('addstudent',[ClgStudentController::class,'addStudent']);

Route::put('updatestudent',[ClgStudentController::class,'updatestudent']);

Route::delete('deletestudent/{id}',[ClgStudentController::class,'deletestudent']);

Route::get('search/{name}',[ClgStudentController::class,'search']);