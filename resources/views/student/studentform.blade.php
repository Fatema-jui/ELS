@extends('master')
@section('content')

<h2>Create Student Form</h2>
<form action="{{route('student.submit')}}" method="post">

@csrf
    <div class="form-group">
        <label for="student_name" class="form-label">Student Name:</label>
        <input name="student_name" type="text" class="form-control" id="student_name" placeholder="enter student name..">
    </div><br>

    <div class="form-group">
        <label for="email" class="form-label">Email:</label>
        <input name="email" type="email" class="form-control" id="email" placeholder="enter  your email.. ">
    </div><br>

    <div class="form-group">
        <label for="password" class="form-label">Password:</label>
        <input name="password" type="password" class="form-control" id="password" placeholder="enter your password..">
    </div><br>

    <div class="form-group">
        <label for="confirm_password" class="form-label">Confirm Password:</label>
        <input name="confirm_password" type="password" class="form-control" id="confirm_password" placeholder="enter your password..">
    </div><br>

    <div class="form-group">
        <label for="phone_number" class="form-label">Phone Number:</label>
        <input name="phone_number" type="text" class="form-control" id="phone_number" placeholder="enter your phone number..">
    </div><br>

    <div class="form-group">
        <label for="gender" class="form-label">Gender:</label>
        <select name="gender" class="form-control" id="gender">
            <option value="">--select gender--</option>
            <option value="male">Male</option>
            <option value="female">Female</option>
            <option value="others">Others</option>
        </select>
    </div><br>

    <div class="form-group">
        <label for="select_course" class="form-label">Select Course:</label>
        <select name="course_id" class="form-control" id="select_course">
            <option value="">--select course--</option>
            @foreach($courses as $course)
            <option value="{{$course->id}}">{{$course->course_name}}</option>
            @endforeach
        </select>
    </div><br>

    <div class="form-group">
        <label for="learning_lavel" class="form-label">Learning Level:</label>
        <select name="learning_level" class="form-control" id="learning_level">
            <option value="">--learning level--</option>
            <option value="beginner">Beginner</option>
            <option value="intermediate">Intermediate</option>
            <option value="advance">Advance</option>
        </select>
    </div><br>

    <div class="form-group">
        <label for="status" class="form-label">Status:</label>
        <select name="status" class="form-control" id="status">
            <option value="">--select status--</option>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
        </select>
    </div><br>

    <button type="submit" class="btn btn-primary">Submit</button>

</form>

@endsection