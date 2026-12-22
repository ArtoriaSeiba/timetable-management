<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Subject;
use App\Models\Hall;
use App\Models\Day;

class StudentTimetable extends Model
{
    protected $fillable = ['user_id', 'day_id', 'subject_id', 'hall_id', 'time_from', 'time_to'];

    /**
     * Get the subject from timetable.
     */
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Get the day from timetable.
     */
    public function day()
    {
        return $this->belongsTo(Day::class);
    }

    /**
     * Get the hall from timetable.
     */
    public function hall()
    {
        return $this->belongsTo(Hall::class);
    }
}

