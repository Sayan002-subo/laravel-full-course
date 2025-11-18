<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    function homeUser(){
        return view("home");
    }

    function aboutUser(){
        return view("about");
    }
}
