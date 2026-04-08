<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Course;
use App\Models\Student;
use App\Models\Teacher;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'totalStudents' => Student::count(),
            'totalTeachers' => Teacher::count(),
            'totalCourses' => Course::count(),
            'totalUsers' => User::count(),
            'recentStudents' => Student::latest()->take(5)->get(),
            'recentCourses' => Course::latest()->take(5)->get(),
        ];
        
        return view('admin.dashboard', $data);
    }
}