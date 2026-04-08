<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Mark;

class MarkController extends Controller
{
    public function index()
    {
        $studentId = Auth::user()->student->user_id ?? null;
        
        $marks = Mark::with(['enrollment.course', 'recorder'])
            ->whereHas('enrollment', function($q) use ($studentId) {
                $q->where('student_id', $studentId);
            })
            ->get()
            ->groupBy('enrollment.course.course_name');
        
        // Calculate GPA
        $gradePoints = ['A' => 4.0, 'A-' => 3.7, 'B+' => 3.3, 'B' => 3.0, 'B-' => 2.7, 'C' => 2.0, 'F' => 0.0];
        
        $totalPoints = 0;
        $totalCredits = 0;
        
        foreach ($marks as $courseMarks) {
            foreach ($courseMarks as $mark) {
                if (in_array($mark->exam_type, ['final', 'combined'])) {
                    $totalPoints += ($gradePoints[$mark->grade] ?? 0) * $mark->enrollment->course->credit_hours;
                    $totalCredits += $mark->enrollment->course->credit_hours;
                }
            }
        }
        
        $gpa = $totalCredits > 0 ? round($totalPoints / $totalCredits, 2) : 0;
        
        return view('student.marks', compact('marks', 'gpa'));
    }
}