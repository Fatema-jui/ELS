@extends('master')
@section('content')
<h2>Student List</h2>

<a href="{{route('student.form')}}"class="btn btn-primary">Add new Student</a>

<div class="table-responsive">
  <table class="table table-striped table-hover">
    <thead>
      <tr>
        <th scope="col">#</th>
        <th scope="col">Student Name</th>
        <th scope="col">Email</th>
        <!--<th scope="col">Password</th>-->
        <th scope="col">Phone Number</th>
        <th scope="col">Gender</th>
        <th scope="col">Select Course</th>
        <th scope="col">Learning Level</th>
        <th scope="col">Status</th>
        <th scope="col">Actions</th>
      </tr>
    </thead>
    <tbody>

    @foreach($students as $student) 

      <tr>
        <th scope="row">{{$student->id}}</th>
        <td>{{ $student->student_name }}</td>
        <td>{{ $student->email }}</td>
        <td>{{$student->phone_number }}</td>
        <td>{{$student->gender}}</td>
        <td>{{$student->course_id}}</td>
        <td>{{$student->learning_level}}</td>
        <td>{{$student->status}}</td>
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