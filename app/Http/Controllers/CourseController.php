<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $status = trim((string) $request->query('status'));
        $allowedStatuses = ['open', 'closed', 'draft'];

        $courses = Course::query()
            ->withCount('enrollments')
            ->when(! \Illuminate\Support\Facades\Auth::check(), fn ($query) => $query->where('status', '!=', 'draft'))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('code', 'like', "%{$search}%")
                      ->orWhere('name', 'like', "%{$search}%")
                      ->orWhere('instructor', 'like', "%{$search}%");
                });
            })
            ->when(in_array($status, $allowedStatuses, true), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('courses.index', compact('courses', 'search', 'status'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(StoreCourseRequest $request)
    {
        $data = $request->validated();

        
        foreach (['photo', 'icon', 'video'] as $f) {
            if ($request->hasFile($f)) {
                if (isset($course) && $course->$f) Storage::disk('public')->delete($course->$f);
                $data[$f] = $request->file($f)->store('courses', 'public');
            }
        }

        $course = Course::create($data);

        return to_route('courses.index')
            ->with('success', 'Kursus berhasil ditambahkan.');
    }

    public function show(Course $course)
    {
        abort_if(! \Illuminate\Support\Facades\Auth::check() && $course->status === 'draft', 404);

        $course->loadCount('enrollments')->load(['enrollments.participant']);

        return view('courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    public function update(UpdateCourseRequest $request, Course $course)
    {
        $data = $request->validated();

        
        foreach (['photo', 'icon', 'video'] as $f) {
            if ($request->hasFile($f)) {
                if (isset($course) && $course->$f) Storage::disk('public')->delete($course->$f);
                $data[$f] = $request->file($f)->store('courses', 'public');
            }
        }

        $course->update($data);

        return to_route('courses.show', $course)
            ->with('success', 'Kursus berhasil diperbarui.');
    }

    public function destroy(Course $course)
    {
        $courseLabel = "{$course->code} - {$course->name}";

        Storage::disk('public')->delete(array_filter([$course->photo, $course->icon, $course->video]));

        $course->delete();

        return to_route('courses.index')
            ->with('success', 'Kursus berhasil dihapus.');
    }
}