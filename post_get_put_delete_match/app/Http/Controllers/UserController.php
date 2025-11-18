<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    //
    function getmethod(Request $request){
        return $request;
    }

    function postmethod(Request $request){
        return $request;
    }

    function putmethod(){
        return "Put route method";
    }

    function deletemethod(){
        return "Delete route method";
    }
    function group1(){
        return "This is group1";
    }
    function group2(){
        return "This is group2";
    }

    
}
