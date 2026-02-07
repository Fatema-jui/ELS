@extends('master')
@section('content')

<h2>Create Instructor Form</h2>

<form action="{{route('instructor.submit')}}" method="post">
@csrf    

    <div class="form-group">
        <label for="name" class="form-label">Instructor Name:</label>
        <input name="name" type="text" class="form-control" id="name" placeholder="enter instructor name here.. ">
    </div><br>


    <div class="form-group">
        <label for="email" class="form-label">Email:</label>
        <input name="email" type="email" class="form-control" id="email" placeholder="enter your email..">
    </div><br>


    <div class="form-group">
        <label for="password" class="form-label">Password:</label>
        <input name="password" type="password" class="form-control" id="password" placeholder="enter  your password..">
    </div><br>


    <div class="form-group">
        <label for="password" class="form-label"> Confirm Password:</label>
        <input name="password" type="password" class="form-control" id="password" placeholder="enter  your password..">
    </div><br>


    <div class="form-group">
        <label for="number" class="form-label">Phone Number:</label>
        <input name="number" type="number" class="form-control" id="number" placeholder="enter your phone number..">
    </div><br>


    <div class="form-group">
        <label for="gender" class="form-label">Gender:</label>
        <select name="gender"  class="form-control" id="gender" placeholder="enter your designation..">
            <option value="">--select gender--</option>
            <option value="male">Male</option>
            <option value="female">Female</option>
            <option value="others">Others</option>
        </select>
    </div><br>


    <div class="form-group">
        <label for="designation" class="form-label">Designation:</label>
        <select name="designation"  class="form-control" id="designation" placeholder="enter your designation..">
            <option value="">--select designation--</option>
            <option value="instructor">Instructor</option>
            <option value="senior instructor">Senior Instructor</option>
            <option value="technical instructor">technical Instructor</option>
            <option value="mentor">Mentor</option>
            <option value="course creator">Course Creator</option>
        </select>
    </div><br>


     <div class="form-group">
        <label for="expertise" class="form-label">Expertise:</label>
        <select name="category_id" class="form-control" id="expertise">
            <option value="">--Expertise--</option>
            @foreach($categories as $category)
            <option value="{{$category->id}}">{{$category->name}}</option>
            @endforeach
        </select> 
     </div><br>


     <div class="form-group">
        <label for="experience">Experience:</label>
        <select name="experience" class="form-control" id="experience">
            <option value="">--Experience--</option>
            <option value="0-1 years">0-1 years</option>
            <option value="1-3 years">1-3 years</option>
            <option value="3-5 years">3-5 years</option>
            <option value="5+ years">5+ years</option>
        </select>
     </div><br>


     <div class="form-group">
        <label for="teach_level" class="form-label">Teaching Level:</label>
        <select name="teach_level" class="form-control" id="teach_level">
            <option value="">--teaching level--</option>
            <option value="beginner">Beginner</option>
            <option value="intermediate">Intermediate</option>
            <option value="advance">Advance</option>
        </select>
     </div><br>



    <div class="form-group">
        <label for="status" class="form-label">Select Status:</label>
        <select name="status" id="status" class="form-control">
            <option value="">--select status--</option>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
        </select>
    </div><br>
    

<button type="submit" class="btn btn-primary">Submit</button>
</form>
@endsection