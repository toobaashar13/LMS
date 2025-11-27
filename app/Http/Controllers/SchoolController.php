<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\School;

class SchoolController extends Controller
{
    // List all schools
    public function index()
    {
        $schools = School::all(); // ya paginate(10) agar chaho
        return view('schools.index', compact('schools'));
    }

    // Show create form
    public function create()
    {
        return view('schools.create');
    }

    // Store new school
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'city' => 'required|string|max:100',
            'province' => 'required|string|max:100',
            'postal_code' => 'required|string|max:20',
            'phone_number' => 'required|string|max:20',
            'email' => 'required|email|max:100',
            'principal_name' => 'required|string|max:100',
            'established_year' => 'required|digits:4|integer',
            'website' => 'required|string|max:255',
        ]);
         // Get tenant_id safely; fallback to 1 if not set
    $tenantId = auth()->check() && isset(auth()->user()->tenant_id) 
                ? auth()->user()->tenant_id 
                : 1;

    // Automatically add tenant_id and default status
    School::create(array_merge($request->all(), [
        'tenant_id' => $tenantId,
        'status' => 1, // Active by default
        ]));

        return redirect()->route('super_admin.schools.index')->with('success', 'School created successfully!');
    }

    // Show edit form
    public function edit($id)
    {
        $school = School::findOrFail($id);
        return view('schools.edit', compact('school'));
    }

    public function show($id)
    {
    $school = School::findOrFail($id);
    return view('schools.show', compact('school'));
    }

    // Update school
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'city' => 'required|string|max:100',
            'province' => 'required|string|max:100',
            'postal_code' => 'required|string|max:20',
            'phone_number' => 'required|string|max:20',
            'email' => 'required|email|max:100',
            'principal_name' => 'required|string|max:100',
            'established_year' => 'required|digits:4|integer',
            'website' => 'required|string|max:255',
        ]);

        $school = School::findOrFail($id);
        $school->update($request->all());

       return redirect()->route('super_admin.schools.index')
                 ->with('success', 'School updated successfully!');

    }

    // Toggle status (soft delete)
    public function toggleStatus($id)
    {
        $school = School::findOrFail($id);
        $school->status = $school->status ? 0 : 1; // Active <-> Inactive
        $school->save();

        return redirect()->back()->with('success', 'School status updated successfully!');
    }
}
