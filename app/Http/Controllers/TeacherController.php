<?php

namespace App\Http\Controllers;
use App\Models\School;
use Illuminate\Http\Request;
use App\Models\Teacher;

class TeacherController extends Controller
{
    public function index()
    {
         $teachers = Teacher::with('school')->get(); // Eager load school
        

        return view('super_admin.teacher.index', compact('teachers'));
    }

    public function create()
    {
        $schools = School::all();
        return view('super_admin.teacher.create',compact('schools'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'school_id' => 'required|exists:schools,id',
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'cnic_number' => 'required|string|unique:teachers',
            'email' => 'required|email|unique:teachers',
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'province' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            
        ]);

        Teacher::create(array_merge($request->all(), [
            'tenant_id' => auth()->user()->tenant_id,
            'status' => 1
        ]));

        return redirect()->route('super_admin.teachers.index')->with('success', 'Teacher created successfully!');
    }

    public function edit($id)
    {
        $teacher = Teacher::findOrFail($id);
        return view('super_admin.teachers.edit', compact('teacher'));
    }

    public function update(Request $request, $id)
    {
        $teacher = Teacher::findOrFail($id);

        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'cnic_number' => 'required|string|unique:teachers,cnic_number,'.$teacher->id,
            'email' => 'required|email|unique:teachers,email,'.$teacher->id,
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'province' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
        ]);

        $teacher->update($request->all());

        return redirect()->route('super_admin.teachers.index')->with('success', 'Teacher updated successfully!');
    }

    public function toggleStatus($id)
    {
        $teacher = Teacher::findOrFail($id);
        $teacher->status = $teacher->status ? 0 : 1;
        $teacher->save();

        return redirect()->back()->with('success', 'Teacher status updated successfully!');
    }

    public function show($id)
    {
        $teacher = Teacher::findOrFail($id);
        return view('super_admin.teachers.show', compact('teacher'));
    }
}
