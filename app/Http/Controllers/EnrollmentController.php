<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EnrollmentController extends Controller
{
    public function index()
    {
        $enrollments = Enrollment::with(['participant', 'course'])
            ->latest()
            ->get();

        return view('enrollments.index', compact('enrollments'));
    }

    public function create()
    {
        $participants = Participant::orderBy('name')->get();
        $courses = Course::whereIn('status', ['open', 'active'])
            ->orderBy('name')
            ->get();

        return view('enrollments.create', compact('participants', 'courses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(
            [
                'participant_id' => ['required', 'exists:participants,id'],
                'course_id'      => [
                    'required',
                    'exists:courses,id',
                    Rule::unique('enrollments')->where(
                        fn ($query) => $query->where('participant_id', $request->participant_id)
                    ),
                ],
            ],
            [
                'course_id.unique' => 'Participant ini sudah terdaftar pada course tersebut.',
            ]
        );

        $course = Course::withCount('enrollments')->findOrFail($data['course_id']);

        if ($course->enrollments_count >= $course->quota) {
            return back()->withInput()->withErrors(['course_id' => 'Kuota course ini sudah penuh.']);
        }

        $data['status'] = 'registered';
        Enrollment::create($data);

        return redirect()->route('enrollments.index')
            ->with('success', 'Enrollment berhasil disimpan.');
    }

    public function update(Request $request, Enrollment $enrollment)
    {
        $enrollment->update($request->validate(['status' => ['required', 'in:registered,completed']]));

        return back()->with('success', 'Status enrollment diperbarui.');
    }

    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();

        return back()->with('success', 'Enrollment dihapus.');
    }
}
