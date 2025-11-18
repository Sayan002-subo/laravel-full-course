<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Contracts\Service\Attribute\Required;

class UserController extends Controller
{
    //
    function addUser(Request $request) {
        
        $request->validate([
            'name'=>'required | min:3 | max: 10',                                 
            'email'=>'required | email',                                 
            'city'=>'required |max:20 |uppercase',                                 
            'skill'=>'required',                                 
            'gender'=>'required',                                 
        ],[
            'name.required'=>'name can not be empty',
            'name.min'=>'name nimimum character should be 3',
            'name.max'=>'name maximum character limit is 20',
            'email.required'=>'email is mandatory to fill',
            'email.email'=>'This email is not valid',
            'city.required'=>'You have to fill out the field',
            'city.max'=>'city is must be under 20 character',
            'city.uppercase'=>'city must be in uppercase'
        ]);
        return $request;
    }
    
}
