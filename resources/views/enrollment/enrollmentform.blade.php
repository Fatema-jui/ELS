@extends('master')
@section('content')
<h2>Create Enrollment Form</h2>


<form action="{{route('enrollment.submit')}}" method="post">


@csrf
<div class="form-group">
    <label for="select_student" class="form-label">Select Student:</label>
    <select name="student_id" class="form-control" id="select_student">
        <option>--select student--</option>
        @foreach($students as $student)
        <option value="{{$student->id}}">{{$student->student_name}}</option>
        @endforeach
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
    <label for="enrollment_date" class="form-label">Enrollment Date:</label>
    <input name=enrollment_date type="date" class="form-control" id="enrollment_date">
</div><br>

<div class="form-group">
    <label for="payment_method" class="form-label">Payment Method:</label>
    <select name="payment_method" class="form-control" id="payment_method">
        <option value="">--payment method--</option>
        <option value="bkash">Bkash</option>
        <option value="nagad">Nagad</option>
        <option value="cash">Cash</option>
    </select>
</div><br>

<div class="form-group">
    <label for="payment_status" class="form-label">Payment Status:</label>
    <select name="payment_status" class="form-control" id="payment_status">
        <option value="">--payment status--</option>
        <option value="paid">Paid</option>
        <option value="pending">Pending</option> 
    </select>
</div><br>


<div class="form-group">
    <label for="enrollment_status" class="form-label">Enrollment Status:</label>
    <select name="enrollment_status" class="form-control" id="enrollment_status">
        <option value="">--enrollment status--</option>
        <option value="enrolled">Enrolled</option>
        <option value="pending">Pending</option>
        <option value="cancelled">Cancelled</option>
    </select>
</div><br>

<!--<div class="form-group">
    <label for="status" class="form-label">Status:</label>
    <select name="status" class="form-control" id="status">
        <option value="">--status--</option>
        <option value="active">Active</option>
        <option value="inactive">Inactive</option>
    </select>
</div>--><br>

<button  class="btn btn-primary" type="submit">Submit</button>

</form>

@endsection