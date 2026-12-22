@extends('layouts.template')
@section('content')
<div class="row px-2 mb-3" style="justify-content: space-between">
    <div class="">
        <h4 class="font-weight-bold">Halls</h4>
    </div>
    <div class="">
        <a class="btn btn-success" href="{{ route('halls.create') }}"> <i class="fas fa-plus mr-1"></i> New Hall</a>
    </div>
</div>

<table class="table table-bordered bg-white">
    <tr>
        <th>No.</th>
        <th>Lecture Hall Name</th>
        <th>Action</th>
    </tr>

    @foreach ($halls as $hall)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $hall->lecture_hall_name }}</td>
            <td>
                <a class="btn btn-outline-primary btn-sm" href="{{ route('halls.show', $hall->id) }}">View</a>
                <a class="btn btn-outline-success btn-sm" href="{{ route('halls.edit', $hall->id) }}"><i class="fas fa-edit"></i></a>
            </td>
        </tr>
    @endforeach
</table>
@endsection

