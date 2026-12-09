<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SchoolClassController extends Controller
{
    public function index(): View
    {
        $classes = SchoolClass::withCount(['students', 'schedules', 'tasks'])
            ->orderBy('level')
            ->orderBy('name')
            ->paginate(12);

        return view('admin.classes.index', compact('classes'));
    }

    public function create(): View
    {
        return view('admin.classes.form', ['schoolClass' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        SchoolClass::create($this->validated($request));

        return redirect()->route('admin.classes.index')->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function edit(SchoolClass $schoolClass): View
    {
        return view('admin.classes.form', ['schoolClass' => $schoolClass]);
    }

    public function update(Request $request, SchoolClass $schoolClass): RedirectResponse
    {
        $schoolClass->update($this->validated($request));

        return redirect()->route('admin.classes.index')->with('success', 'Kelas berhasil diperbarui.');
    }

    public function destroy(SchoolClass $schoolClass): RedirectResponse
    {
        if ($schoolClass->users()->exists() || $schoolClass->schedules()->exists()) {
            return back()->with('error', 'Kelas masih memiliki klien atau jadwal. Pindahkan data terlebih dahulu.');
        }

        $schoolClass->delete();

        return redirect()->route('admin.classes.index')->with('success', 'Kelas berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'level' => ['required', 'in:SD,SMP,SMA'],
            'academic_year' => ['nullable', 'string', 'max:20'],
        ], [
            'name.required' => 'Nama kelas wajib diisi.',
            'level.required' => 'Tingkat wajib dipilih.',
            'level.in' => 'Tingkat harus SD, SMP, atau SMA.',
        ]);
    }
}
