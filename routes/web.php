<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// --- THE MAGIC LINES (Now with HomeController included!) ---
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentTimetableController;
use App\Http\Controllers\HallController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\LecturerGroupController;
// ---------------------------------------------------------

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

// --- We updated this line to the new syntax too! ---
Route::get('/home', [HomeController::class, 'index'])->name('home');


// Student Routes 
Route::get('/students', [StudentController::class, 'index'])->name('students.index');
Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');
Route::post('/students', [StudentController::class, 'store'])->name('students.store');
Route::get('/students/{student}', [StudentController::class, 'show'])->name('students.show');
Route::get('/students/{student}/edit', [StudentController::class, 'edit'])->name('students.edit');
Route::put('/students/{student}', [StudentController::class, 'update'])->name('students.update');
Route::delete('/students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');

// Other Resource Routes (Leave these alone for now until you reach their parts in the lab)
Route::resource('subjects', \App\Http\Controllers\SubjectController::class);
Route::resource('halls', \App\Http\Controllers\HallController::class);
Route::resource('timetables', \App\Http\Controllers\StudentTimetableController::class);
Route::resource('groups', \App\Http\Controllers\LecturerGroupController::class);

// Temporary setup route for lab convenience (do not keep in production)
Route::get('/setup-days', function () {
    \App\Models\Day::firstOrCreate(['day_name' => 'Monday'], ['day_name' => 'Monday']);
    \App\Models\Day::firstOrCreate(['day_name' => 'Tuesday'], ['day_name' => 'Tuesday']);
    \App\Models\Day::firstOrCreate(['day_name' => 'Wednesday'], ['day_name' => 'Wednesday']);
    \App\Models\Day::firstOrCreate(['day_name' => 'Thursday'], ['day_name' => 'Thursday']);
    \App\Models\Day::firstOrCreate(['day_name' => 'Friday'], ['day_name' => 'Friday']);
    \App\Models\Day::firstOrCreate(['day_name' => 'Saturday'], ['day_name' => 'Saturday']);
    \App\Models\Day::firstOrCreate(['day_name' => 'Sunday'], ['day_name' => 'Sunday']);

    return 'Days added successfully!';
});

