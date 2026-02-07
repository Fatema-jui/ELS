<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Course;
use App\Models\Enrollment;

class EnrollmentController extends Controller
{
    public function enrollindex(){
        $enrollments=Enrollment::all();
        return view('enrollment.enrollindex',compact('enrollments'));
    }

    public function enrollform(){
        $students=Student::all();
        $courses=Course::all();

        return view('enrollment.enrollmentform',compact('students','courses'));
    }

    public function enrollsubmit(Request $request){
       // dd($request->all());
       Enrollment::create([
        'student_id'=>$request->student_id,
        'course_id'=>$request->course_id,
        'enrollment_date'=>$request->enrollment_date,
        'payment_method'=>$request->payment_method,
        'payment_status'=>$request->payment_status,
        'enrollment_status'=>$request->enrollment_status,
        //'status'=>$request->status

       ]);
       return redirect()->route('enrollment');
        
    }
}
