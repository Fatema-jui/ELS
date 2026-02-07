@extends('master')
@section('content')

<h2>Instructor List</h2>

<a href="{{route('instructor.create.form')}}" class="btn btn-primary">Add new Instructor</a>

<div class="table-responsive">
  <table class="table table-striped table-hover">
    <thead>
      <tr>
        <th scope="col">#</th>
        <th scope="col">Instructor Name</th>
        <th scope="col">Email</th>
        <!--<th scope="col">Password</th>
        <th scope="col">Phone</th>-->
        <th scope="col">Gender</th>
        <th scope="col">Designation</th>
        <th scope="col">Category_id</th>
        <th scope="col">Experience</th>
        <th scope="col">Teach_level</th>
        <th scope="col">Status</th>
        <th scope="col">Actions</th>
      </tr>
    </thead>
    <tbody>

    @foreach($instructors as $instructor) 

      <tr>
        <th scope="row">{{$instructor->id}}</th>
        <td>{{ $instructor->name }}</td>
        <td>{{ $instructor->email }}</td>
        <!--<td>{{$instructor->password}}</td>
        <td>{{ $instructor->phone }}</td>-->
        <td>{{$instructor->gender}}</td>
        <td>{{$instructor->designation}}</td>
        <td>{{$instructor->category_id}}</td>
        <td>{{$instructor->experience}}</td>
        <td>{{$instructor->teach_level}}</td>
        <td>{{$instructor->status}}</td>
        <td>
        <div class="btn-group" role="group"  style="gap: 5px;">
          <a href="{{route('instructor.view',$instructor->id)}}" class="btn btn-primary btn-sm">View</a>
          <a href="" class="btn btn-warning btn-sm" >Edit</a>
          <a href="" class="btn btn-danger btn-sm">Delete</a>
        </div></td>
      </tr>

    @endforeach
 

    </tbody>
  </table>
</div>

@endsection