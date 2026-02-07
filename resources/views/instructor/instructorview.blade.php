@extends('master')
@section('content')

<div class="container mt-4">
    <h3 class="mb-3 text-primary">Instructor View</h3>

    <div class="card shadow-sm border-0" style="max-width:600px;">
        <div class="card-body p-0">

            <table class="table table-striped mb-0">
                <tbody>
                    <tr>
                        <th style="width:30%">Name</th>
                        <td>{{$instructor->name}}</td>
                    </tr>

                    <tr>
                        <th>Email</th>
                        <td>{{$instructor->email}}</td>
                    </tr>

                    <tr>
                        <th>Gender</th>
                        <td>{{$instructor->gender}}</td>
                    </tr>

                     <tr>
                        <th>Designation</th>
                        <td>{{$instructor->designation}}</td>
                    </tr>

                     <tr>
                        <th>Category_id</th>
                        <td>{{$instructor->category_id}}</td>
                    </tr>

                     <tr>
                        <th>Experience</th>
                        <td>{{$instructor->experience}}</td>
                    </tr>

                     <tr>
                        <th>Teach_level</th>
                        <td>{{$instructor->teach_level}}</td>
                    </tr>

                    
                    <tr>
                        <th>Status</th>
                        <td>
                            @if($instructor->status == 1 || $instructor->status == 'active')
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">Inactive</span>
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>

        </div>
    </div>
</div>

@endsection
