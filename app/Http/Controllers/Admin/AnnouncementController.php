<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\SchoolClass;
use App\Models\User;
use App\Notifications\AnnouncementPublished;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        $classId = $request->integer('class') ?: null;

        $announcements = Announcement::with('schoolClass')
            ->when($classId, fn ($query) => $query->where('school_class_id', $classId))
            ->latest('published_at')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('admin.announcements.index', [
            'announcements' => $announcements,
            'classes' => $this->classes(),
            'classId' => $classId,
        ]);
    }

    public function create(): View
    {
        return view('admin.announcements.form', [
            'announcement' => null,
            'classes' => $this->classes(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['created_by'] = $request->user()->id;

        $announcement = Announcement::create($data);

        if ($announcement->published_at) {
            $this->notifyStudents($announcement);
        }

        return redirect()->route('admin.announcements.index')->with('success', 'Pengumuman berhasil disimpan.');
    }

    public function edit(Announcement $announcement): View
    {
        return view('admin.announcements.form', [
            'announcement' => $announcement,
            'classes' => $this->classes(),
        ]);
    }

    public function update(Request $request, Announcement $announcement): RedirectResponse
    {
        $wasPublished = $announcement->published_at !== null;

        $announcement->update($this->validated($request, $announcement));

        if (! $wasPublished && $announcement->published_at) {
            $this->notifyStudents($announcement);
        }

        return redirect()->route('admin.announcements.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();

        return redirect()->route('admin.announcements.index')->with('success', 'Pengumuman berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Announcement $announcement = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'body' => ['required', 'string', 'max:3000'],
            'school_class_id' => ['nullable', 'exists:school_classes,id'],
        ], [
            'title.required' => 'Judul pengumuman wajib diisi.',
            'body.required' => 'Isi pengumuman wajib diisi.',
        ]);

        if ($request->boolean('publish_now')) {
            $data['published_at'] = $announcement?->published_at ?? now();
        } else {
            $data['published_at'] = $announcement?->published_at;
        }

        return $data;
    }

    private function notifyStudents(Announcement $announcement): void
    {
        $students = User::where('role', User::ROLE_STUDENT)
            ->where('is_active', true)
            ->when($announcement->school_class_id, fn ($query) => $query->where('school_class_id', $announcement->school_class_id))
            ->get();

        Notification::send($students, new AnnouncementPublished($announcement));
    }

    private function classes()
    {
        return SchoolClass::orderBy('level')->orderBy('name')->get();
    }
}
