@extends('layouts.template')

@section('content')
<div class="row mb-3">
    <div class="col-lg-12 d-flex justify-content-between align-items-center">
        <h4 class="font-weight-bold">List of Students</h4>
        <a class="btn btn-success" href="{{ route('students.create') }}">
            <i class="fas fa-plus mr-1"></i> Add New Student
        </a>
    </div>
</div>

@if ($message = Session::get('success'))
    <div class="alert alert-success shadow-sm">
        <p class="mb-0">{{ $message }}</p>
    </div>
@endif

<div class="bg-white shadow-sm rounded">
    <table class="table table-bordered mb-0">
        <thead>
            <tr>
                <th>No.</th>
                <th>Name</th>
                <th>Email</th>
                <th>Joined On</th>
                <th width="160px">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($students as $student)
            <tr>
                <td class="align-middle">{{ $loop->iteration }}</td>
                <td class="align-middle">{{ $student->name }}</td>
                <td class="align-middle">{{ $student->email }}</td>
                <td class="align-middle">{{ $student->created_at }}</td>
                <td class="align-middle">
                    <a class="btn btn-outline-info btn-sm" href="{{ route('students.show', $student->id) }}">View</a>
                    <a class="btn btn-outline-success btn-sm" href="{{ route('students.edit', $student->id) }}">
                        <i class="fas fa-edit"></i>
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection