<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    //

    function view(){
        return "This is the list of students";
    }
    function add(){
        return "New student add";
    }
    function delete(){
        return "This is reject student";
    }

    function input($name){
        return "Hi I am ".$name;
    }
}
