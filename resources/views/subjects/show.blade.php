@extends('layouts.template')
@section('content')
<div class="row px-2 mb-4" style="justify-content: space-between">
    <div class="">
        <h4 class="font-weight-bold">Subject Details</h4>
    </div>
    <div class="">
        <a class="btn btn-outline-primary" href="{{ route('subjects.edit', $subject->id) }}"> <i class="fas fa-edit mr-1"></i>Edit</a>
    </div>
</div>

<div class="p-4 bg-white" style="border-radius: 12px; border: 1px solid #dee2e6;">
    <div class="row">
        <div class="col-md-6">
            <div class="font-weight-bold text-muted">Subject Code</div>
            <div>{{ $subject->subject_code }}</div>
        </div>
        <div class="col-md-6">
            <div class="font-weight-bold text-muted">Subject Name</div>
            <div>{{ $subject->subject_name }}</div>
        </div>
    </div>
</div>

<div class="mt-4">
    <a class="btn btn-outline-primary" href="{{ route('subjects.index') }}"> Back</a>
</div>
@endsection

