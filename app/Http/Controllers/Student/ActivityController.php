<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $category = $request->string('category')->toString();
        $status = $request->string('status')->toString() ?: 'upcoming';

        $activities = Activity::with('schoolClass')
            ->forClass($user->school_class_id)
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->when($status === 'upcoming', fn ($query) => $query->where('starts_at', '>=', now()->startOfDay()))
            ->when($status === 'past', fn ($query) => $query->where('starts_at', '<', now()->startOfDay()))
            ->orderBy('starts_at', $status === 'past' ? 'desc' : 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('student.activities.index', [
            'activities' => $activities,
            'category' => $category,
            'status' => $status,
        ]);
    }
}
