<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    function addUser(Request $request){
        //echo "add user function .....";
        //return $request;
        echo "Name is: $request->name";
        echo "<br>";
        echo $request->email;
        echo "<br>";
        echo $request->city;

    }
}
