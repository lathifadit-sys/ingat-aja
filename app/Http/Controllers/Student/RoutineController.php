<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\DailyRoutine;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class RoutineController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $now = now();

        $routines = DailyRoutine::forUser($user->id)
            ->active()
            ->orderBy('sort_order')
            ->orderBy('start_time')
            ->get();

        $current = $routines->first(fn (DailyRoutine $routine) => $this->isCurrent($routine, $now));
        $next = $routines->first(fn (DailyRoutine $routine) => $this->startAt($routine, $now)->greaterThan($now));

        return view('student.routines.index', compact('routines', 'current', 'next', 'now'));
    }

    private function startAt(DailyRoutine $routine, Carbon $now): Carbon
    {
        return $now->copy()->setTimeFromTimeString($routine->start_time);
    }

    private function isCurrent(DailyRoutine $routine, Carbon $now): bool
    {
        $start = $this->startAt($routine, $now);
        $end = $routine->end_time
            ? $now->copy()->setTimeFromTimeString($routine->end_time)
            : $start->copy()->addMinutes(30);

        if ($end->lessThanOrEqualTo($start)) {
            $end->addDay();
        }

        return $now->betweenIncluded($start, $end);
    }
}
