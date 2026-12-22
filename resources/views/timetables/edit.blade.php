@extends('layouts.template')
@section('content')
<div class="row px-2 mb-4" style="justify-content: space-between">
    <div class="">
        <h4 class="font-weight-bold">Edit Timetable</h4>
    </div>
    <div class="">
        <form action="{{ route('timetables.destroy', $timetable->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger"><i class="fas fa-trash-alt mr-2"></i> Delete</button>
        </form>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Whoops!</strong> There were some problems with your input.<br><br>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="p-4" style="background-color: white; border-radius: 12px; box-shadow: rgba(0, 0, 0, 0.15) 1.95px 1.95px 2.6px;">
    <form method="POST" action="{{ route('timetables.update', $timetable->id) }}">
        @csrf
        @method('PUT')

        <div class="mt-4 d-flex justify-content-between">
             <a href="{{ route('timetables.index') }}" class="btn btn-outline-primary">Back</a>
             <button type="submit" class="btn btn-success">Update</button>
        </div>

        <div class="mt-4">
            <div class="form-group">
                <label for="day_id">Day</label>
                <select name="day_id" id="day_id" class="form-control" required>
                    <option value="">-- Select Day --</option>
                    @foreach ($days as $id => $day_name)
                        <option value="{{ $id }}" {{ $timetable->day_id == $id ? 'selected' : '' }}>{{ $day_name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="subject_id">Subject</label>
                <select name="subject_id" id="subject_id" class="form-control" required>
                    <option value="">-- Select Subject --</option>
                    @foreach ($subjects as $id => $subject_name)
                        <option value="{{ $id }}" {{ $timetable->subject_id == $id ? 'selected' : '' }}>{{ $subject_name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="hall_id">Hall</label>
                <select name="hall_id" id="hall_id" class="form-control" required>
                    <option value="">-- Select Hall --</option>
                    @foreach ($halls as $id => $lecture_hall_name)
                        <option value="{{ $id }}" {{ $timetable->hall_id == $id ? 'selected' : '' }}>{{ $lecture_hall_name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="time_from">Time From</label>
                <input type="time" name="time_from" id="time_from" class="form-control" value="{{ $timetable->time_from }}" required>
            </div>

            <div class="form-group">
                <label for="time_to">Time To</label>
                <input type="time" name="time_to" id="time_to" class="form-control" value="{{ $timetable->time_to }}" required>
            </div>
        </div>
    </form>
</div>
@endsection

