<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Announcement;
use App\Models\Schedule;
use App\Models\Task;
use App\Models\TaskCompletion;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $classId = $user->school_class_id;

        $todaySchedules = Schedule::with('subject')
            ->forClass($classId)
            ->where('day_of_week', now()->isoWeekday())
            ->ordered()
            ->get();

        $todayActivities = Activity::forClass($classId)
            ->whereDate('starts_at', today())
            ->orderBy('starts_at')
            ->get();

        $upcomingTasks = Task::with(['subject', 'completions' => fn ($query) => $query->where('user_id', $user->id)])
            ->forClass($classId)
            ->where('due_at', '>=', now()->startOfDay())
            ->orderBy('due_at')
            ->limit(5)
            ->get();

        $overdueTasks = Task::with(['subject', 'completions' => fn ($query) => $query->where('user_id', $user->id)])
            ->forClass($classId)
            ->where('due_at', '<', now())
            ->orderByDesc('due_at')
            ->limit(3)
            ->get();

        $totalTasks = Task::forClass($classId)->count();
        $completedTasks = TaskCompletion::where('user_id', $user->id)
            ->whereHas('task', fn ($query) => $query->forClass($classId))
            ->count();
        $progress = $totalTasks > 0 ? (int) round($completedTasks / $totalTasks * 100) : 0;

        $announcements = Announcement::published()
            ->forClass($classId)
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('student.dashboard', compact(
            'user',
            'todaySchedules',
            'todayActivities',
            'upcomingTasks',
            'overdueTasks',
            'totalTasks',
            'completedTasks',
            'progress',
            'announcements',
        ));
    }
}
