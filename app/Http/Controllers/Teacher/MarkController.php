<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Mark;
use Illuminate\Http\Request;

class MarkController extends Controller
{
    public function index()
    {
        $teacherId = Auth::user()->teacher->user_id ?? null;
        $myCourses = Course::where('teacher_id', $teacherId)->pluck('course_id');
        
        $enrollments = Enrollment::with(['student.user', 'course', 'mark'])
            ->whereIn('course_id', $myCourses)
            ->paginate(15);
        
        return view('teacher.marks.index', compact('enrollments'));
    }

    public function edit($enrollmentId)
    {
        $enrollment = Enrollment::with(['student.user', 'course', 'mark'])->findOrFail($enrollmentId);
        return view('teacher.marks.edit', compact('enrollment'));
    }

    public function update(Request $request, $enrollmentId)
    {
        $request->validate([
            'marks_obtained' => 'nullable|numeric|min:0|max:100',
        ]);

        $recordedBy = Auth::user()->user_id;

        if ($request->filled('marks_obtained')) {
            Mark::updateOrCreate(
                ['enrollment_id' => $enrollmentId],
                [
                    'marks_obtained' => $request->marks_obtained,
                    'recorded_by' => $recordedBy,
                ]
            );
        } else {
            // Delete marks if value is empty
            Mark::where('enrollment_id', $enrollmentId)->delete();
        }

        return redirect()->route('teacher.marks.index')->with('success', 'Marks updated successfully!');
    }
}