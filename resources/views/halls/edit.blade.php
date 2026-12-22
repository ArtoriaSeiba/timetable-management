@extends('layouts.template')
@section('content')
<div class="row px-2 mb-4" style="justify-content: space-between">
    <div class="">
        <h4 class="font-weight-bold">Edit Hall</h4>
    </div>
    <div class="">
        <form action="{{ route('halls.destroy', $hall->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger"><i class="fas fa-trash-alt mr-2"></i> Delete</button>
        </form>
    </div>
</div>

<div class="p-4" style="background-color: white; border-radius: 12px; box-shadow: rgba(0, 0, 0, 0.15) 1.95px 1.95px 2.6px;">
    <form method="POST" action="{{ route('halls.update', $hall->id) }}">
        @csrf
        @method('PUT')

        <div class="mt-4">
            <div class="form-group">
                <label for="lecture_hall_name">Lecture Hall Name</label>
                <input type="text" name="lecture_hall_name" id="lecture_hall_name" class="form-control" value="{{ $hall->lecture_hall_name }}" required>
            </div>

            <div class="form-group mt-3">
                <label for="lecture_hall_place">Lecture Hall Place</label>
                <input type="text" name="lecture_hall_place" id="lecture_hall_place" class="form-control" value="{{ $hall->lecture_hall_place }}" required>
            </div>

            <div class="form-group mt-3">
                <a href="{{ route('halls.index') }}" class="btn btn-outline-primary">Back</a>
                <button type="submit" class="btn btn-success">Update</button>
            </div>
        </div>
    </form>
</div>
@endsection

