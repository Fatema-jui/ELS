<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Student;

class StudentController extends Controller
{
    public function studentindex(){
        $students=Student::all();
        return view('student.studentindex',compact('students'));
    }

    public function studentform(){
        $courses=Course::all();
        return view('student.studentform',compact('courses'));
    }

    public function studentsubmit(Request $request){
        //dd($request->all());
        Student::create([
            'student_name'=>$request->student_name,
            'email'=>$request->email,
            'password'=>$request->password,
            'phone_number'=>$request->phone,
            'gender'=>$request->gender,
            'course_id'=>$request->course_id,
            'learning_level'=>$request->learning_level,
            'status'=>$request->status

        ]);
        return redirect()->route('student');
    }
}
