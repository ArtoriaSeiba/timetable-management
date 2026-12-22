@extends('layouts.template')
@section('content')
<div class="row px-2 mb-4" style="justify-content: space-between">
    <div class="">
        <h4 class="font-weight-bold">Edit Subject</h4>
    </div>
    <div class="">
        <form action="{{ route('subjects.destroy', $subject->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger"><i class="fas fa-trash-alt mr-2"></i> Delete</button>
        </form>
    </div>
</div>

<div class="p-4" style="background-color: white; border-radius: 12px; box-shadow: rgba(0, 0, 0, 0.15) 1.95px 1.95px 2.6px;">
    <form method="POST" action="{{ route('subjects.update', $subject->id) }}">
        @csrf
        @method('PUT')

        <div class="mt-4">
            <div class="form-group">
                <label for="subject_code">Subject Code</label>
                <input type="text" name="subject_code" id="subject_code" class="form-control" value="{{ $subject->subject_code }}" required>
            </div>

            <div class="form-group mt-3">
                <label for="subject_name">Subject Name</label>
                <input type="text" name="subject_name" id="subject_name" class="form-control" value="{{ $subject->subject_name }}" required>
            </div>

            <div class="form-group mt-3">
                <a href="{{ route('subjects.index') }}" class="btn btn-outline-primary">Back</a>
                <button type="submit" class="btn btn-success">Update</button>
            </div>
        </div>
    </form>
</div>
@endsection

