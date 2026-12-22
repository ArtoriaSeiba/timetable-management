@extends('layouts.template')
@section('content')
<div class="row px-2 mb-4" style="justify-content: space-between">
    <div class="">
        <h4 class="font-weight-bold">New Subject</h4>
    </div>
</div>

<div class="p-4" style="background-color: white; border-radius: 12px; box-shadow: rgba(0, 0, 0, 0.15) 1.95px 1.95px 2.6px;">
    <form method="POST" action="{{ route('subjects.store') }}">
        @csrf

        <div class="mt-4">
            <div class="form-group">
                <label for="subject_code">Subject Code</label>
                <input type="text" name="subject_code" id="subject_code" class="form-control" value="{{ old('subject_code') }}" required>
            </div>

            <div class="form-group mt-3">
                <label for="subject_name">Subject Name</label>
                <input type="text" name="subject_name" id="subject_name" class="form-control" value="{{ old('subject_name') }}" required>
            </div>

            <div class="form-group mt-3">
                <a href="{{ route('subjects.index') }}" class="btn btn-outline-primary">Back</a>
                <button type="submit" class="btn btn-success">Submit</button>
            </div>
        </div>
    </form>
</div>
@endsection

