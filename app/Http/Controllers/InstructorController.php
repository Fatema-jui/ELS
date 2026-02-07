<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Instructor;

class InstructorController extends Controller
{
    public function instructorindex(){
        $instructors=Instructor::all();

    return view('instructor.instructorindex',compact('instructors'));
    }


    public function instructorform(){
        $categories=Category::all();
        return view('instructor.instructorform',compact('categories'));
    }

    public function instructorsubmit(Request $request){
        Instructor::create([
        'name'=>$request->name,
        'email'=>$request->email,
        'password'=>$request->password,
        'phone'=>$request->number,
        'gender'=>$request->gender,
        'designation'=>$request->designation,
        'category_id'=>$request->category_id,
        'experience'=>$request->experience,
        'teach_level'=>$request->teach_level,
        'status'=>$request->status

    ]);

    return redirect()->route('instructor');

    }

    public function instructorview($id){
        $instructor=Instructor::find($id);
        return view('instructor.instructorview',compact('instructor'));
       

    }


}
