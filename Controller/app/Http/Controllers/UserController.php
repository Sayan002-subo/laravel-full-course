<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class UserController extends Controller
{
    function home(){
        $name = 'sayan';
        $users = ['sayan', 'shrabani', 'myjaan'];
        return view("home", ["name"=>$name,"users"=>$users]);
    }
    function getUser(){
        //return "Sayan Mondal";
        return view("user");
    }

    function whatAbout(){
        return "Hello I am sayan mondal";
    }

    function pass($name){
        //return "Hello I am ".$name;
        return view("pass",['name'=>$name]);
    }

    function adminLogin(){
        //return view('admin.login');
        if(view::exists('admin.signup')){
            return view('admin.signup');
        }else{
            echo "No data found";
        }
    }

    function userAbout(){
        return view('about');
    }
}
