<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $classId = $request->integer('class') ?: null;

        $students = User::with('schoolClass')
            ->where('role', User::ROLE_STUDENT)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%");
                });
            })
            ->when($classId, fn ($query) => $query->where('school_class_id', $classId))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('admin.students.index', [
            'students' => $students,
            'classes' => $this->classes(),
            'search' => $search,
            'classId' => $classId,
        ]);
    }

    public function create(): View
    {
        return view('admin.students.form', [
            'student' => null,
            'classes' => $this->classes(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $data['role'] = User::ROLE_STUDENT;
        $data['is_active'] = $request->boolean('is_active', true);

        User::create($data);

        return redirect()->route('admin.students.index')->with('success', 'Akun klien berhasil dibuat.');
    }

    public function edit(User $student): View
    {
        abort_unless($student->isStudent(), 404);

        return view('admin.students.form', [
            'student' => $student,
            'classes' => $this->classes(),
        ]);
    }

    public function update(Request $request, User $student): RedirectResponse
    {
        abort_unless($student->isStudent(), 404);

        $data = $this->validated($request, $student);

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $data['is_active'] = $request->boolean('is_active');

        $student->update($data);

        return redirect()->route('admin.students.index')->with('success', 'Data klien berhasil diperbarui.');
    }

    public function destroy(User $student): RedirectResponse
    {
        abort_unless($student->isStudent(), 404);

        $student->delete();

        return redirect()->route('admin.students.index')->with('success', 'Akun klien berhasil dihapus.');
    }

    public function toggle(User $student): RedirectResponse
    {
        abort_unless($student->isStudent(), 404);

        $student->update(['is_active' => ! $student->is_active]);

        return back()->with('success', $student->is_active
            ? 'Akun klien diaktifkan.'
            : 'Akun klien dinonaktifkan.');
    }

    public function resetPassword(User $student): RedirectResponse
    {
        abort_unless($student->isStudent(), 404);

        $password = Str::password(12, symbols: false);

        $student->update(['password' => $password]);

        return back()->with('success', "Password {$student->username} direset. Password baru: {$password}");
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?User $student = null): array
    {
        $request->merge([
            'email' => $request->filled('email') ? $request->input('email') : null,
        ]);

        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => [
                'required', 'string', 'max:30', 'alpha_dash',
                Rule::unique('users', 'username')->ignore($student?->id),
            ],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($student?->id)],
            'school_class_id' => ['required', 'exists:school_classes,id'],
            'password' => [$student ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama klien wajib diisi.',
            'username.required' => 'Username/NIS wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
            'username.unique' => 'Username/NIS sudah dipakai.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah dipakai akun lain.',
            'school_class_id.required' => 'Kelas wajib dipilih.',
            'password.required' => 'Password awal wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);
    }

    private function classes()
    {
        return SchoolClass::orderBy('level')->orderBy('name')->get();
    }
}
