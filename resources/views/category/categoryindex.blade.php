@extends('master')
@section('content')

<h2>Category List</h2>

<a href="{{route('category.create.form')}}" class="btn btn-primary">Add new Category</a>

<div class="table-responsive">
  <table class="table table-striped table-hover">
    <thead>
      <tr>
        <th scope="col">#</th>
        <th scope="col">Category Name</th>
        <th scope="col">Category Description</th>
        <th scope="col">image</th>
        <th scope="col">Status</th>
        <th scope="col">Actions</th>
      </tr>
    </thead>
    <tbody>

    @foreach($categories as $category) 

      <tr>
        <th scope="row">{{$category->id}}</th>
        <td>{{ $category->name }}</td>
        <td>{{ $category->description }}</td>
        <td>{{$category->image}}</td>
        <td>{{ $category->status }}</td>
        <td>
        <div class="btn-group" role="group"  style="gap: 5px;">
          <a href="{{route('category.view',$category->id)}}" class="btn btn-primary btn-sm">View</a>
          <a href="" class="btn btn-warning btn-sm" >Edit</a>
          <a href="" class="btn btn-danger btn-sm">Delete</a>
        </div></td>
      </tr>

    @endforeach
 

    </tbody>
  </table>
</div>

@endsection


