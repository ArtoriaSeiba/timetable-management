@extends('layouts.template')
@section('content')
<div class="row px-2 mb-4" style="justify-content: space-between">
    <div class="">
        <h4 class="font-weight-bold">New Lecturer Group</h4>
    </div>
</div>

<div class="p-4" style="background-color: white; border-radius: 12px; box-shadow: rgba(0, 0, 0, 0.15) 1.95px 1.95px 2.6px;">
    <form method="POST" action="{{ route('groups.store') }}">
        @csrf

        <div class="mt-4">
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}">
            </div>

            <div class="form-group mt-3">
                <label for="part">Part</label>
                <input type="text" name="part" id="part" class="form-control" value="{{ old('part') }}">
            </div>

            <div class="form-group mt-3">
                <a href="{{ route('groups.index') }}" class="btn btn-outline-primary">Back</a>
                <button type="submit" class="btn btn-success">Submit</button>
            </div>
        </div>
    </form>
</div>
@endsection

