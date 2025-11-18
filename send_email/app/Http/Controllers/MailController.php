<?php

namespace App\Http\Controllers;

use App\Mail\WelcomeEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class MailController extends Controller
{
    function sendEmail(){
        $to = "sm1142249@gmail.com";
        $msg = "dummy mail you have to use this mail at any cost";
        $subject = "Code step by step";
        Mail::to($to)->send(new WelcomeEmail($msg, $subject));
    }

    function sendMailForm(Request $request){
        $to = $request->to;
        $msg = $request->message;
        $subject = $request->subject;
        Mail::to($to)->send(new WelcomeEmail($msg, $subject));
        return "Email Send";
    }
    
}
