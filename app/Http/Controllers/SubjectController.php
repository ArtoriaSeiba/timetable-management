<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subject;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::all();
        return view('subjects.index', compact('subjects'));
    }

    public function create()
    {
        return view('subjects.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject_code' => 'required',
            'subject_name' => 'required',
        ]);

        $result = Subject::create([
            'subject_code' => $request->subject_code,
            'subject_name' => $request->subject_name,
        ]);

        if (!$result) {
            return redirect()->route('subjects.index')
                ->with('failed', 'Subject not created');
        }

        return redirect()->route('subjects.index')
            ->with('success', 'Subjects created successfully.');
    }

    public function show(Subject $subject)
    {
        return view('subjects.show', compact('subject'));
    }

    public function edit(Subject $subject)
    {
        return view('subjects.edit', compact('subject'));
    }

    public function update(Request $request, Subject $subject)
    {
        $request->validate([
            'subject_code' => 'required',
            'subject_name' => 'required',
        ]);

        $result = $subject->update([
            'subject_code' => $request->subject_code,
            'subject_name' => $request->subject_name,
        ]);

        if (!$result) {
            return redirect()->route('subjects.index')
                ->with('failed', 'Subject not updated');
        }

        return redirect()->route('subjects.index')
            ->with('success', 'Subjects updated successfully');
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();

        return redirect()->route('subjects.index')
            ->with('success', 'Subject deleted successfully');
    }
}

