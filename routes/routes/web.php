<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('home');
});

//route::redirect('/home','/');

//Route::view('/home','home');

Route::get('/about/{name}/{age}', function($name,$age){
    return view('about', ['name'=>$name,'age'=>$age]);
});