<?php

namespace App\Http\Controllers;

use App\Models\clgstudent;
use Illuminate\Http\Request;

class ClgStudentController extends Controller
{
    //
    function list(){
        return clgstudent::all();
    }

    function addStudent(Request $request){
        $clgstudent = new clgstudent();
        $clgstudent->name=$request->name;
        $clgstudent->email=$request->email;
        $clgstudent->phone=$request->phone;

        if($clgstudent->save()){
            return ["result"=>"student added"];
        }else{
            return ["result"=>"student added failed"];
        }
    }

    function updatestudent(Request $request){
        $clgstudent = clgstudent::find($request->id);
        $clgstudent->name=$request->name;
        $clgstudent->email=$request->email;
        $clgstudent->phone=$request->phone;
        if($clgstudent->save()){
            return ["result"=>"student updated"];
        }else{
            return ["result"=>"student not updated"];
        }
    }

    function deletestudent($id){
        $clgstudent = clgstudent::destroy($id);
        if($clgstudent){
            return ['result'=>'student record deleted'];
        }else{
            return ['result'=>'student record not deleted'];
        }
    }

    function search($name){
        $clgstudent = clgstudent::where('name','like',"%$name%")->get();
        if($clgstudent){
            return ["result"=>$clgstudent];
        }else{
            return ["result"=>"Result not found"];
        }
    }
}
