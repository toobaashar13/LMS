<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Classroom; // Import Classroom model

class TeacherController extends Controller
{
    public function dashboard()
    {
        return view('teacher.dashboard');
    }

    public function myClasses()
    {
        // Fetch classes for this teacher within their tenant
        $classes = Classroom::where('teacher_id', auth()->id())
                            ->where('tenant_id', auth()->user()->tenant_id)
                            ->get();

        // Return view with classes
        return view('teacher.classes.index', compact('classes'));
    }
}
