<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $class = $user->schoolClass;

        $schedules = $class
            ? Schedule::with('subject')
                ->where('school_class_id', $class->id)
                ->ordered()
                ->get()
                ->groupBy('day_of_week')
            : collect();

        return view('student.schedule', compact('class', 'schedules'));
    }
}
