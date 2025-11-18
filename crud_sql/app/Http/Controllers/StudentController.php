<?php

namespace App\Http\Controllers;

use App\Models\Clgstudent;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    //
    function student(Request $request){

        $request->validate([
            'name'=>'required | min:3 | max:26',
            'email'=>'required |email',
            'phone'=>'required | max:11',
        ] ,[
            'name.required'=>'name field must be fill required',
            'name.min'=>'Minumum character must be 3',
        ]);

        $clgstudent = new Clgstudent();
        $clgstudent->name=$request->name;
        $clgstudent->email=$request->email;
        $clgstudent->phone=$request->phone;

        $clgstudent->save();

        if($clgstudent){
            return redirect('addstudentlist');
        }else{
            return "No student added";
        }

    }

    function list(){
        $clgStudentData = Clgstudent::paginate(4);
        //return view('list-clgStudent');
        return view('list-clgStudent',['clgStudent'=>$clgStudentData]);
    }

    function delete($id){
        $deleted = Clgstudent::destroy($id);
        if($deleted){
            return redirect('addstudentlist');
        }else{
            return "Data not deleted";
        }
    }

    function edit($id){
        $edit = Clgstudent::find($id);
        return view('edit',['editdata'=>$edit]);
    }

    function update(Request $request, $id){
        $clgstudent = Clgstudent::find($id);
        $clgstudent->name=$request->name;
        $clgstudent->email=$request->email;
        $clgstudent->phone=$request->phone;

        if($clgstudent->save()){
            return redirect('addstudentlist');
        }else{
            return "Not updated";
        }
    }

    function search(Request $request) {
        $studentData = Clgstudent::where('name','like',"%$request->search%")->get();
        return view('list-clgStudent',['clgStudent'=>$studentData, 'search'=>$request->search]);
    }
}
