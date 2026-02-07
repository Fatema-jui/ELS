<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Instructor;
use App\Models\Course;

class CourseController extends Controller
{
    public function courseindex(){
       $courses= Course::all();

        return view('course.courseindex',compact('courses'));
    }

    public function courseform(){

        $categories=Category::all();
        $instructors=Instructor::all();

        return view('course.courseform',compact('categories','instructors'));
    }
    
    public function coursesubmit(Request $request){
     //dd($request->all());
    Course::create([

      
        'course_name'=>$request->name,
        'category_id'=>$request->category_id,
        'course_description'=>$request->course_description,
        'course_image'=>$request->course_image,
        'instructor_id'=>$request->instructor_id,
        'course_duration'=>$request->course_duration,
        'course_level'=>$request->course_level,
        'course_price'=>$request->course_price,
        'course_type'=>$request->course_type,
        'status'=>$request->status


    ]);
      return redirect()->route('course');


    }






}
