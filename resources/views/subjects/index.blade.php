@extends('layouts.template')
@section('content')
<div class="row px-2 mb-3" style="justify-content: space-between">
    <div class="">
        <h4 class="font-weight-bold">Subjects</h4>
    </div>
    <div class="">
        <a class="btn btn-success" href="{{ route('subjects.create') }}"> <i class="fas fa-plus mr-1"></i> New Subject</a>
    </div>
</div>

<table class="table table-bordered bg-white">
    <tr>
        <th>No.</th>
        <th>Subject Code</th>
        <th>Subject Name</th>
        <th>Action</th>
    </tr>

    @foreach ($subjects as $subject)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $subject->subject_code }}</td>
            <td>{{ $subject->subject_name }}</td>
            <td>
                <a class="btn btn-outline-primary btn-sm" href="{{ route('subjects.show', $subject->id) }}">View</a>
                <a class="btn btn-outline-success btn-sm" href="{{ route('subjects.edit', $subject->id) }}"><i class="fas fa-edit"></i></a>
            </td>
        </tr>
    @endforeach
</table>
@endsection

