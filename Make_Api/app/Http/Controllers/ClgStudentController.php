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

}
