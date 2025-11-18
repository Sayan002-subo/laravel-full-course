<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UploadController extends Controller
{
    //
   /*  function uploadfile(Request $request){
        //return "upload function called";
        $path = $request->file('file')->store('uploads', 'public');  // stored in storage/app/public/uploads

        $fileNameArray = explode('/',$path);
        $fileName = $fileNameArray[1];
        return view('display',['path'=>$fileName]);

    }  */

        public function uploadfile(Request $request)
{
    $path = $request->file('file')->store('uploads', 'public');  // this returns "uploads/filename.jpg"

    return view('display', ['path' => $path]);  // Pass full relative path
}
 
}
