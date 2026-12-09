<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\TaskCompletion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $classId = $user->school_class_id;
        $status = $request->string('status')->toString();

        $base = Task::query()->where('school_class_id', $classId);

        $total = (clone $base)->count();
        $done = (clone $base)
            ->whereHas('completions', fn ($query) => $query->where('user_id', $user->id))
            ->count();
        $late = (clone $base)
            ->where('due_at', '<', now())
            ->whereDoesntHave('completions', fn ($query) => $query->where('user_id', $user->id))
            ->count();
        $pending = max(0, $total - $done - $late);

        $tasks = (clone $base)
            ->with([
                'subject',
                'completions' => fn ($query) => $query->where('user_id', $user->id),
            ])
            ->when($status === 'selesai', fn ($query) => $query
                ->whereHas('completions', fn ($inner) => $inner->where('user_id', $user->id)))
            ->when($status === 'belum', fn ($query) => $query
                ->where('due_at', '>=', now())
                ->whereDoesntHave('completions', fn ($inner) => $inner->where('user_id', $user->id)))
            ->when($status === 'terlambat', fn ($query) => $query
                ->where('due_at', '<', now())
                ->whereDoesntHave('completions', fn ($inner) => $inner->where('user_id', $user->id)))
            ->orderBy('due_at')
            ->paginate(12)
            ->withQueryString();

        return view('student.tasks.index', [
            'tasks' => $tasks,
            'status' => $status,
            'counts' => compact('total', 'done', 'pending', 'late'),
        ]);
    }

    public function complete(Request $request, Task $task): RedirectResponse
    {
        $user = $request->user();

        abort_unless(
            $user->school_class_id !== null && $task->school_class_id === $user->school_class_id,
            403,
            'Tugas ini bukan untuk kelasmu.'
        );

        $completion = TaskCompletion::where('task_id', $task->id)
            ->where('user_id', $user->id)
            ->first();

        if ($completion) {
            $completion->delete();

            return back()->with('success', 'Tanda selesai dibatalkan.');
        }

        TaskCompletion::create([
            'task_id' => $task->id,
            'user_id' => $user->id,
            'completed_at' => now(),
        ]);

        return back()->with('success', 'Hebat! Tugas ditandai selesai.');
    }
}
