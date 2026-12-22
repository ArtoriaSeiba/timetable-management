<?php

namespace App\Http\Controllers;

use App\Models\Hall;
use App\Models\User;
use App\Models\StudentTimetable;
use App\Models\Subject;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        // Using User model for the students count based on your database structure
        $studentsCount = \App\Models\User::count(); 
        
        // Counting the rest of the models
        $subjectsCount = \App\Models\Subject::count();
        $hallsCount = \App\Models\Hall::count();
        $timetablesCount = \App\Models\StudentTimetable::count();

        // Passing them all to the view exactly how Blackbox configured it
        return view('home', compact('studentsCount', 'subjectsCount', 'hallsCount', 'timetablesCount'));
    }
}

