<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $classId = $request->integer('class') ?: null;
        $status = $request->string('status')->toString();
        $search = $request->string('search')->toString();

        $tasks = Task::with(['schoolClass', 'subject'])
            ->withCount('completions')
            ->when($classId, fn ($query) => $query->where('school_class_id', $classId))
            ->when($search !== '', fn ($query) => $query->where('title', 'like', "%{$search}%"))
            ->when($status === 'upcoming', fn ($query) => $query->where('due_at', '>=', now()))
            ->when($status === 'overdue', fn ($query) => $query->where('due_at', '<', now()))
            ->orderByDesc('due_at')
            ->paginate(12)
            ->withQueryString();

        return view('admin.tasks.index', [
            'tasks' => $tasks,
            'classes' => $this->classes(),
            'subjects' => Subject::orderBy('name')->get(),
            'classId' => $classId,
            'status' => $status,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.tasks.form', [
            'task' => null,
            'classes' => $this->classes(),
            'subjects' => Subject::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['created_by'] = $request->user()->id;

        Task::create($data);

        return redirect()->route('admin.tasks.index')->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function edit(Task $task): View
    {
        return view('admin.tasks.form', [
            'task' => $task,
            'classes' => $this->classes(),
            'subjects' => Subject::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        $task->update($this->validated($request));

        return redirect()->route('admin.tasks.index')->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $task->delete();

        return redirect()->route('admin.tasks.index')->with('success', 'Tugas berhasil dihapus.');
    }

    public function progress(Task $task): View
    {
        $task->load(['schoolClass', 'subject', 'completions.user']);

        $students = User::where('role', User::ROLE_STUDENT)
            ->where('school_class_id', $task->school_class_id)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $completedIds = $task->completions->pluck('user_id')->all();
        $completed = count(array_intersect($students->pluck('id')->all(), $completedIds));
        $total = $students->count();
        $percent = $total > 0 ? (int) round($completed / $total * 100) : 0;

        return view('admin.tasks.progress', compact('task', 'students', 'completedIds', 'completed', 'total', 'percent'));
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'school_class_id' => ['required', 'exists:school_classes,id'],
            'subject_id' => ['nullable', 'exists:subjects,id'],
            'due_at' => ['required', 'date'],
        ], [
            'title.required' => 'Judul tugas wajib diisi.',
            'school_class_id.required' => 'Kelas wajib dipilih.',
            'due_at.required' => 'Tenggat waktu wajib diisi.',
        ]);

        return $data;
    }

    private function classes()
    {
        return SchoolClass::orderBy('level')->orderBy('name')->get();
    }
}
