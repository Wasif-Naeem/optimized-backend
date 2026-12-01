<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class StudentController extends Controller
{
    //
    public function index(Request $request){

        $page = max(1,$request->integer('page',1));

        $users = Cache::tags('users')
                ->remember("user_page_{$page}",now()->addMinutes(10),function(){
                return User::select('id','name','email')
                ->with('students:id,name,email,phone,address,user_id')
                ->paginate(10);
                
        });

        //lazy laoding
        // $users = User::all();
        // foreach($users as $users){
        //     $users['students'] = $users->students;
        // }
        return view('welcome',compact('users'));
    }
}
