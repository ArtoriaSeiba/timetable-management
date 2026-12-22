<div class="row px-2 mb-3" style="justify-content: space-between">
    <div class="">
        <h4 class="font-weight-bold">Student Timetables</h4>
    </div>
    <div class="">
        <a class="btn btn-success" href="{{ route('timetables.create') }}"> <i class="fas fa-plus mr-1"></i> New Timetable</a>
    </div>
</div>

@if ($message = Session::get('success'))
    <div class="alert alert-success">
        <p>{{ $message }}</p>
    </div>
@endif

@if ($message = Session::get('failed'))
    <div class="alert alert-danger">
        <p>{{ $message }}</p>
    </div>
@endif

<table class="table table-bordered bg-white">
    <tr>
        <th>No.</th>
        <th>Day</th>
        <th>Subject</th>
        <th>Hall</th>
        <th>Time From</th>
        <th>Time To</th>
        <th>Action</th>
    </tr>

    @foreach ($timetables as $timetable)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $timetable->day ? $timetable->day->day_name : '' }}</td>
            <td>{{ $timetable->subject ? $timetable->subject->subject_name : '' }}</td>
            <td>{{ $timetable->hall ? $timetable->hall->lecture_hall_name : '' }}</td>
            <td>{{ $timetable->time_from }}</td>
            <td>{{ $timetable->time_to }}</td>
            <td>
                <a class="btn btn-outline-primary btn-sm" href="{{ route('timetables.show', $timetable->id) }}">View</a>
                <a class="btn btn-outline-success btn-sm" href="{{ route('timetables.edit', $timetable->id) }}"><i class="fas fa-edit"></i></a>
            </td>
        </tr>
    @endforeach
</table>

