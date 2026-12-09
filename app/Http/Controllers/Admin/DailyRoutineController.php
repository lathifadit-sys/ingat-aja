<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DailyRoutine;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DailyRoutineController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->toString();
        $userId = $request->integer('user') ?: null;

        $routines = DailyRoutine::with('user')
            ->when($search !== '', fn ($query) => $query->where('title', 'like', "%{$search}%"))
            ->when($userId, fn ($query) => $query->where('user_id', $userId))
            ->orderBy('start_time')
            ->paginate(20)
            ->withQueryString();

        return view('admin.routines.index', [
            'routines' => $routines,
            'clients' => $this->clients(),
            'search' => $search,
            'userId' => $userId,
        ]);
    }

    public function create(): View
    {
        return view('admin.routines.form', [
            'routine' => null,
            'clients' => $this->clients(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        if (blank($data['sort_order'] ?? null)) {
            $data['sort_order'] = (int) DailyRoutine::where('user_id', $data['user_id'])->max('sort_order') + 1;
        }

        DailyRoutine::create($data);

        return redirect()->route('admin.routines.index')->with('success', 'Jadwal harian berhasil ditambahkan.');
    }

    public function edit(DailyRoutine $routine): View
    {
        return view('admin.routines.form', [
            'routine' => $routine,
            'clients' => $this->clients(),
        ]);
    }

    public function update(Request $request, DailyRoutine $routine): RedirectResponse
    {
        $data = $this->validated($request);

        if (blank($data['sort_order'] ?? null)) {
            unset($data['sort_order']);
        }

        $routine->update($data);

        return redirect()->route('admin.routines.index')->with('success', 'Jadwal harian berhasil diperbarui.');
    }

    public function destroy(DailyRoutine $routine): RedirectResponse
    {
        $routine->delete();

        return redirect()->route('admin.routines.index')->with('success', 'Jadwal harian berhasil dihapus.');
    }

    public function toggle(DailyRoutine $routine): RedirectResponse
    {
        $routine->update(['is_active' => ! $routine->is_active]);

        return back()->with('success', $routine->is_active
            ? 'Jadwal harian diaktifkan.'
            : 'Jadwal harian dinonaktifkan.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'title' => ['required', 'string', 'max:150'],
            'category' => ['required', Rule::in(array_keys(DailyRoutine::CATEGORIES))],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i'],
            'reminder_minutes_before' => ['required', 'integer', 'min:0', 'max:120'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'user_id.required' => 'Klien wajib dipilih.',
            'title.required' => 'Nama kegiatan wajib diisi.',
            'category.required' => 'Kategori wajib dipilih.',
            'start_time.required' => 'Jam mulai wajib diisi.',
            'start_time.date_format' => 'Format jam mulai tidak valid.',
            'end_time.date_format' => 'Format jam selesai tidak valid.',
            'reminder_minutes_before.required' => 'Waktu pengingat wajib diisi.',
            'reminder_minutes_before.min' => 'Waktu pengingat tidak boleh negatif.',
        ]);

        $data['days_of_week'] = null;
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }

    private function clients()
    {
        return User::with('schoolClass')
            ->where('role', User::ROLE_STUDENT)
            ->where('is_active', true)
            ->orderBy('name')
            ->get()
            ->mapWithKeys(fn (User $user) => [
                $user->id => $user->name.($user->schoolClass ? ' - '.$user->schoolClass->label : ''),
            ]);
    }
}
