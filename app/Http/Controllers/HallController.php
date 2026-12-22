<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hall;

class HallController extends Controller
{
    public function index()
    {
        $halls = Hall::all();
        return view('halls.index', compact('halls'));
    }

    public function create()
    {
        return view('halls.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'lecture_hall_name' => 'required',
            'lecture_hall_place' => 'required',
        ]);

        $result = Hall::create([
            'lecture_hall_name' => $request->lecture_hall_name,
            'lecture_hall_place' => $request->lecture_hall_place,
        ]);

        if (!$result) {
            return redirect()->route('halls.index')
                ->with('failed', 'Hall not created');
        }

        return redirect()->route('halls.index')
            ->with('success', 'Halls created successfully.');
    }

    public function show(Hall $hall)
    {
        return view('halls.show', compact('hall'));
    }

    public function edit(Hall $hall)
    {
        return view('halls.edit', compact('hall'));
    }

    public function update(Request $request, Hall $hall)
    {
        $request->validate([
            'lecture_hall_name' => 'required',
            'lecture_hall_place' => 'required',
        ]);

        $result = $hall->update([
            'lecture_hall_name' => $request->lecture_hall_name,
            'lecture_hall_place' => $request->lecture_hall_place,
        ]);

        if (!$result) {
            return redirect()->route('halls.index')
                ->with('failed', 'Hall not updated');
        }

        return redirect()->route('halls.index')
            ->with('success', 'Halls updated successfully');
    }

    public function destroy(Hall $hall)
    {
        $hall->delete();

        return redirect()->route('halls.index')
            ->with('success', 'Halls deleted successfully');
    }
}

