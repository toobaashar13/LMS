<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student; // Import Student model
use App\Models\Grade;   // Import Grade model

class ParentController extends Controller
{
    public function dashboard()
    {
        return view('parent.dashboard');
    }

    public function childProgress()
    {
        // Get the child of this parent
        $child = Student::where('parent_id', auth()->id())
                        ->where('tenant_id', auth()->user()->tenant_id)
                        ->first();

        // Get grades of the child
        $grades = [];
        if($child) {
            $grades = Grade::where('student_id', $child->id)->get();
        }

        return view('parent.child_progress', compact('child', 'grades'));
    }
}
