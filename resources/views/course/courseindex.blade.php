@extends('master')
@section('content')
<h2>Course List</h2>

<a href="{{route('course.form')}}" class="btn btn-primary">Add new Course</a>

<div class="table-responsive">
  <table class="table table-striped table-hover">
    <thead>
      <tr>
        <th scope="col">#</th>
        <th scope="col">Course Name</th>
        <th scope="col">Select Category</th>
        <th scope="col">Course Description</th>
        <th scope="col">Upload image</th>
        <th scope="col">Select Instructor</th>
        <th scope="col">Course Duration</th>
        <th scope="col">Course Level</th>
        <th scope="col">Course Price</th>
        <th scope="col">Course Type</th>
        <th scope="col">Status</th>
        <th scope="col">Actions</th>
      </tr>
    </thead>
    <tbody>

    @foreach($courses as $course) 

      <tr>
        <th scope="row">{{$course->id}}</th>
        <td>{{ $course->course_name }}</td>
        <td>{{$course->category_id}}</td>
        <td>{{$course->course_description}}</td>
        <td>{{$course->ccourse_image}}</td>
        <td>{{ $course->instructor_id }}</td>
        <td>{{$course->course_duration}}</td>
        <td>{{$course->course_level}}</td>
        <td>{{$course->course_price}}</td>
        <td>{{$course->course_type}}</td>
        <td>{{ $course->status }}</td>
        <td>
        <div class="btn-group" role="group"  style="gap: 5px;">
          <a href="" class="btn btn-primary btn-sm">View</a>
          <a href="" class="btn btn-warning btn-sm" >Edit</a>
          <a href="" class="btn btn-danger btn-sm">Delete</a>
        </div></td>
      </tr>

    @endforeach
 

    </tbody>
  </table>
</div>
@endsection