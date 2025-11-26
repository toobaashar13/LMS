<?php

namespace App\Http\Controllers;
use App\Models\Course; // Import Course model
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function dashboard()
    {
        return view('student.dashboard');
    }

    public function myCourses()
    {
        // Fetch courses for this student's tenant
        $courses = Course::where('tenant_id', auth()->user()->tenant_id)->get();

        return view('student.courses.index', compact('courses'));
    }
}
