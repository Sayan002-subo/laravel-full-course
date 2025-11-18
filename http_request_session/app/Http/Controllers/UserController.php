<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    //
    function login(Request $request){
        echo "Request method is: " .$request->method();
        echo "<br>";
        echo "Request path is: " .$request->path();
        echo "<br>";
        echo "Request url is: " .$request->url();
        echo "<br>";
        echo "Request url is: " .$request->name;
        echo "<br>";
        echo "Request method is: " .$request->password;
        echo "<br>";
        print_r($request->input());
    }


    /////SESSION THROUGH AND CAUGHT

    function loginagain(Request $request){
        $request->session()->put('name',$request->input('name'));
        $request->session()->put('allData',$request->input());
        //echo session('name');  ///how to session get
        return redirect('profile');
    }

    function logout(){
        session()->pull('name');
        return redirect('profile');
    }

    function addflashsession(){
        //your DB code
        return "Add Flash Session completed";
    }
}
