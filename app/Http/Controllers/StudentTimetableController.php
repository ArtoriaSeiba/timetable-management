<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subject;
use App\Models\StudentTimetable;
use App\Models\Day;

use App\Models\Hall;

class StudentTimetableController extends Controller
{
    public function index()
    {
        $timetables = StudentTimetable::with('subject', 'day', 'hall')->get();
        return view('timetables.index', compact('timetables'));
    }

    public function create()
    {
        $timetables = StudentTimetable::get();
        $days = Day::pluck('day_name', 'id');
        $halls = Hall::pluck('lecture_hall_name', 'id');
        $subjects = Subject::pluck('subject_name', 'id', 'subject_code');
        return view('timetables.create', compact('days', 'subjects', 'halls', 'timetables'));
    }

    public function store(Request $request)
    {
        $result = StudentTimetable::create([
            'user_id' => auth()->user()->id,
            'day_id' => $request->day_id,
            'subject_id' => $request->subject_id,
            'hall_id' => $request->hall_id,
            'time_from' => $request->time_from,
            'time_to' => $request->time_to,
        ]);

        if (!$result) {
            return redirect()->route('timetables.index')
                ->with('failed', 'Timetable not created');
        }

        return redirect()->route('timetables.index')
            ->with('success', 'Timetables created successfully.');
    }

    public function show(StudentTimetable $timetable)
    {
        return view('timetables.show', compact('timetable'));
    }

    public function edit(StudentTimetable $timetable)
    {
        $days = Day::pluck('day_name', 'id');
        $halls = Hall::pluck('lecture_hall_name', 'id');
        $subjects = Subject::pluck('subject_name', 'id', 'subject_code');

        return view('timetables.edit', compact('days', 'subjects', 'halls', 'timetable'));
    }

    public function update(Request $request, StudentTimetable $timetable)
    {
        $request->validate([
            'day_id' => 'required',
            'subject_id' => 'required',
            'hall_id' => 'required',
            'time_from' => 'required',
            'time_to' => 'required',
        ]);

        $result = $timetable->update($request->all());

        if (!$result) {
            return redirect()->route('timetables.index')
                ->with('failed', 'Timetable not updated');
        }

        return redirect()->route('timetables.index')
            ->with('success', 'Timetables updated successfully');
    }

    public function destroy(StudentTimetable $timetable)
    {
        $timetable->delete();
        return redirect()->route('timetables.index')
            ->with('success', 'Timetabe deleted successfully');
    }
}

