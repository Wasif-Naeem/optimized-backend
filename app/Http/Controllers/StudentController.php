<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    //
    public function index(){
        $users = User::all();
        foreach($users as $user){
            $user['students'] = $user->students;
        }
        return view('welcome',compact('users'));
    }
}
