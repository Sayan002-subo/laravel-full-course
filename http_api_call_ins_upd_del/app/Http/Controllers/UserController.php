<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Http;

use Illuminate\Support\Facades\DB;

use App\Models\User;

class UserController extends Controller
{
    //
    function getUser(){
        $response = http::get('https://randomuser.me/api/?results=3&inc=name,email,phone,id');
        //return $response;
        $data = $response->body();
        return view('user',['data'=>json_decode($data)]);
    }

    function queris(){
        //$result = DB::table('users')->get();
        //$response = User::all();
        //$response = User::get();
        //$response = User::where('phone','1234')->get();
        //$response = User::where('email','s@gmail.com')->first();
        //$response = User::find(5);
        //$response = [$response];

        //////Insert data

        /* $response = User::insert([
            'name'=>'keya',
            'email'=>'k@gmail.com',
            'phone'=>'987675654',
        ]);

        if($response){
            echo "data inserted successfully";
        }else{
            echo "Not inserted";
        } */

        
        

        //$response = User::all();

        $response = User::where('name','sayan')->update(['phone'=>'14263634545','email'=>'sayan@gmail.com']);

        if($response){
            echo "Updated successfully";
        }else{
            echo "Not updated";
        }

        $response = User::all();

       /*  $response = User::where('name','keya')->delete();

        if($response){
            echo "Deleted successfully";
        }else{
            echo "Not deleted";
        } */

        $response = User::all();

        return view('queris',['results'=>$response]);
    }
}
