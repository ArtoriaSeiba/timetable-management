@extends('layouts.template')

@section('content')
<div class="row mb-3">
    <div class="col-lg-12 d-flex justify-content-between align-items-center">
        <h2 style="font-weight: bold; color: #343a40; margin: 0;">Student Details</h2>
        <a class="btn btn-outline-primary px-4" href="{{ route('students.edit', $student->id) }}">
            <i class="fas fa-edit mr-1"></i> Edit
        </a>
    </div>
</div>

<div class="bg-white shadow-sm rounded p-4 mb-4">
    <div class="row mb-4">
        <div class="col-md-6">
            <h6 class="font-weight-bold text-secondary">Name</h6>
            <p class="mb-0">{{ $student->name }}</p>
        </div>
        <div class="col-md-6">
            <h6 class="font-weight-bold text-secondary">Email</h6>
            <p class="mb-0">{{ $student->email }}</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <h6 class="font-weight-bold text-secondary">Joined On</h6>
            <p class="mb-0">{{ date('d F, Y', strtotime($student->created_at)) }}</p>
        </div>
    </div>
</div>

<div>
    <a class="btn btn-outline-primary px-4" href="{{ route('students.index') }}">Back</a>
</div>
@endsection