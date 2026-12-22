@extends('layouts.template')
@section('content')
<div class="row px-2 mb-3" style="justify-content: space-between">
    <div class="">
        <h4 class="font-weight-bold">Lecturer Groups</h4>
    </div>
    <div class="">
        <a class="btn btn-success" href="{{ route('groups.create') }}"> <i class="fas fa-plus mr-1"></i> New Group</a>
    </div>
</div>

<table class="table table-bordered bg-white">
    <tr>
        <th>No.</th>
        <th>Name</th>
        <th>Part</th>
        <th>Action</th>
    </tr>

    @foreach ($groups as $group)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $group->name }}</td>
            <td>{{ $group->part }}</td>
            <td>
                <a class="btn btn-outline-primary btn-sm" href="{{ route('groups.show', $group->id) }}">View</a>
                <a class="btn btn-outline-success btn-sm" href="{{ route('groups.edit', $group->id) }}"><i class="fas fa-edit"></i></a>
            </td>
        </tr>
    @endforeach
</table>
@endsection

