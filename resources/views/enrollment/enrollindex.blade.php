@extends('master')
@section('content')
<h2>Enrollment List</h2>
<a href="{{route('enrollment.form')}}" class="btn btn-primary">Add new Enrollment</a>

<div class="table-responsive">
  <table class="table table-striped table-hover">
    <thead>
      <tr>
        <th scope="col">#</th>
        <th scope="col">Select Student</th>
        <th scope="col">Select Course</th>
        <th scope="col">Enrollment Date</th>
        <th scope="col">Payment Method</th>
        <th scope="col">Payment Status</th>
        <th scope="col">Enrollment Status</th>
        <th scope="col">Actions</th>
      </tr>
    </thead>
    <tbody>

    @foreach($enrollments as $enrollment) 

      <tr>
        <th scope="row">{{$enrollment->id}}</th>
        <td>{{$enrollment->student_id}}</td>
        <td>{{$enrollment->course_id}}</td>
        <td>{{$enrollment->enrollment_date}}</td>
        <td>{{$enrollment->payment_method}}</td>
        <td>{{$enrollment->payment_status}}</td>
        <td>{{$enrollment->enrollment_status}}</td>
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