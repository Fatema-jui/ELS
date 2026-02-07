@extends('master')
@section('content')

<h2>Create Course Form</h2>

<form action="{{route('course.submit')}}" method="post">

@csrf

    <div class="form-group">
        <label for="name" class="form-label">Course Name:</label>
        <input name="name" type="text" class="form-control" id="name" placeholder="Enter your course  name...">
    </div><br>

    <div class="form-gruop">
        <label for="select_category" class="form-label">Select Category:</label>
            <select name="category_id" class="form-control" id="select_category">
                <option value="">--select category--</option>
                @foreach($categories as $category)
                <option value="{{$category->id}}">{{$category->name}}</option>
                @endforeach
            </select>
    </div><br>

    <div class="form-group">
        <label for="course_description" class="form-label">Course Description:</label>
        <input name="course_description"  type="text" class="form-control" id="course_description" placeholder="Enter course description..">
    </div><br>

    <div class="form-group">
        <label for="course_image" class="form-label">Upload Course image:</label>
        <input name=course_image type="file" class="form-control" id="course_image">
    </div><br>

    <div class="form-group">
        <label for="select_instructor" class="form-label">Select Instructor:</label>
        <select name="instructor_id" class="form-control" id="select_instructor">
            <option value="">--select instructor--</option>
            @foreach($instructors as $instructor)
            <option value="{{$instructor->id}}">{{$instructor->name}}</option>
            @endforeach
        </select>
    </div><br>

    <div class="form-group">
        <label for="course_duration" class="form-label">Course Duraing:</label>
        <select name="course_duration" class="form-control" id="course_duration" >
            <option value="">--select duration--</option>
            <option value="3 months">3 Months</option>
            <option value="6 weeks">6 Weeks</option>
            <option value="40 hours">40 Hours</option>
        </select>
    </div><br>

    <div class="form-group">
        <label for="course_level" class="form-label">Course Level:</label>
        <select name="course_level" class="form-control" id="course_level">
            <option value="">--select course-level--</option>
            <option value="begineer">Beginner</option>
            <option value="intermediate">Intermediate</option>
            <option value="advance">Advance</option>
        </select>
    </div><br>

    <div class="form-group">
        <label for="course_price" class="form-label">Course Price:</label>
        <select name="course_price" class="form-control" id="course_price">
           <option value="">--select course-price--</option>
           <option value="0">Free</option>
           <option value="3000">3000 BTD</option>
           <option value="5000">5000 BTD</option>
        </select>
    </div><br>

    <div class="form-group">
        <label for="course_type" class="form-label">Course Type:</label>
        <select name="course_type" class="form-control" id="course_type">
            <option value="">--course type--</option>
            <option value="paid">Paid</option>
            <option value="unpaid">Unpaid</option>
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