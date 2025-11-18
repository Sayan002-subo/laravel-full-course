<?php

use App\Http\Controllers\ClgStudentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/test',function(){
    return ['name'=> 'Sayan Mondal', 'profession'=> 'student'];
});

Route::get('clgstudent',[ClgStudentController::class,'list']);