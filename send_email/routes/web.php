<?php

use App\Http\Controllers\MailController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('send-mail',[MailController::class,'sendEmail']);

Route::post('send-mail-form',[MailController::class,'sendMailForm']);

Route::view('send-mail-form','send-email');