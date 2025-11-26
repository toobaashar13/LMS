<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student; // Import the Student model
use App\Models\Teacher; // Import the Teacher model if needed

class SchoolAdminController extends Controller
{
    public function dashboard()
    {
        return view('school_admin.dashboard');
    }

    public function students()
    {
        // Fetch students for this tenant
        $students = Student::where('tenant_id', auth()->user()->tenant_id)->get();

        // Return view with students
        return view('school_admin.students.index', compact('students'));
    }

    public function teachers()
    {
        // Fetch teachers for this tenant
        $teachers = Teacher::where('tenant_id', auth()->user()->tenant_id)->get();

        // Return view with teachers
        return view('school_admin.teachers.index', compact('teachers'));
    }
}
