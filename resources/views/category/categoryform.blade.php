@extends('master')
@section('content')

<h2>Create Category Form</h2>

<form action="{{route('category.submit')}}" method="post">
@csrf
    <div class="form-group">
        <label for="name" class="form-label">Category Name:</label>
        <input name="name" type="text" class="form-control" id="name" placeholder="enter category name here.. ">
    </div><br>


    <div class="form-group">
        <label for="description" class="form-label">Description:</label>
        <input name="description" type="text" class="form-control" id="description" placeholder="enter description here..">
    </div><br>

    <div class="form-group">
        <label for="image" class="form-label">Upload Image:</label>
        <input name="image" type="file" class="form-control" id="image" placeholder="enter image here..">
    </div><br>

    <div class="form-group">
        <label for="status" class="form-label">Select Status:</label>
        <select name="status" id="status" class="form-control">
            <option value="">select status</option>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
        </select>
    </div><br>

<button type="submit" class="btn btn-primary">Submit</button>
</form>
@endsection