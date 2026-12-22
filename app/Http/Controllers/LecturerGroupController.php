<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LecturerGroup;

class LecturerGroupController extends Controller
{
    public function index()
    {
        $groups = LecturerGroup::all();
        return view('groups.index', compact('groups'));
    }

    public function create()
    {
        return view('groups.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'nullable|string',
            'part' => 'nullable|string',
        ]);

        $result = LecturerGroup::create([
            'name' => $request->name,
            'part' => $request->part,
        ]);

        if (!$result) {
            return redirect()->route('groups.index')
                ->with('failed', 'Group not created');
        }

        return redirect()->route('groups.index')
            ->with('success', 'Groups created successfully.');
    }

    public function show(LecturerGroup $group)
    {
        return view('groups.show', compact('group'));
    }

    public function edit(LecturerGroup $group)
    {
        return view('groups.edit', compact('group'));
    }

    public function update(Request $request, LecturerGroup $group)
    {
        $request->validate([
            'name' => 'nullable|string',
            'part' => 'nullable|string',
        ]);

        $result = $group->update([
            'name' => $request->name,
            'part' => $request->part,
        ]);

        if (!$result) {
            return redirect()->route('groups.index')
                ->with('failed', 'Group not updated');
        }

        return redirect()->route('groups.index')
            ->with('success', 'Groups updated successfully');
    }

    public function destroy(LecturerGroup $group)
    {
        $group->delete();

        return redirect()->route('groups.index')
            ->with('success', 'Groups deleted successfully');
    }
}

