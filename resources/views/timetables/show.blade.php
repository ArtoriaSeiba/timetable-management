@extends('layouts.template')
@section('content')
<div class="row px-2 mb-4" style="justify-content: space-between">
    <div class="">
        <h4 class="font-weight-bold">Timetable Details</h4>
    </div>
    <div class="">
        <a class="btn btn-outline-primary" href="{{ route('timetables.edit', $timetable->id) }}"> <i class="fas fa-edit mr-1"></i>Edit</a>
    </div>
</div>

<div class="p-4 bg-white" style="border-radius: 12px; border: 1px solid #dee2e6;">
    <div class="row">
        <div class="col-md-4">
            <div class="font-weight-bold text-muted">Day</div>
            <div>{{ $timetable->day ? $timetable->day->day_name : '' }}</div>
        </div>
        <div class="col-md-4">
            <div class="font-weight-bold text-muted">Subject</div>
            <div>{{ $timetable->subject ? $timetable->subject->subject_name : '' }}</div>
        </div>
        <div class="col-md-4">
            <div class="font-weight-bold text-muted">Hall</div>
            <div>{{ $timetable->hall ? $timetable->hall->lecture_hall_name : '' }}</div>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-md-6">
            <div class="font-weight-bold text-muted">Time From</div>
            <div>{{ $timetable->time_from }}</div>
        </div>
        <div class="col-md-6">
            <div class="font-weight-bold text-muted">Time To</div>
            <div>{{ $timetable->time_to }}</div>
        </div>
    </div>
</div>

<div class="mt-4">
    <a class="btn btn-outline-primary" href="{{ route('timetables.index') }}"> Back</a>
</div>
@endsection

