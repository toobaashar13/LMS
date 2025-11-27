<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\School; 
use App\Models\Teacher;
use App\Models\Student;// Import School model

class SuperAdminController extends Controller
{
    // Dashboard for super admin
    public function dashboard()
    {
        // dd("supaer admin dashboard");
        // $schools = School::all(); // No tenant filtering; super admin sees all schools


        // $totalSchools = School::count();
        // $totalTeachers = Teacher::count();
        // $totalStudents = Student::count();

        return view('super_admin.dashboard');
    }
       public function adminDashboard()
    {
        dd("admin dashboard");
        // $schools = School::all(); // No tenant filtering; super admin sees all schools


        // $totalSchools = School::count();
        // $totalTeachers = Teacher::count();
        // $totalStudents = Student::count();

        // return view('super_admin.dashboard' , compact('totalSchools', 'totalTeachers', 'totalStudents'));
    }

       public function parentDashboard()
    {
        dd("parent dashboard");
        // $schools = School::all(); // No tenant filtering; super admin sees all schools


        // $totalSchools = School::count();
        // $totalTeachers = Teacher::count();
        // $totalStudents = Student::count();

        // return view('super_admin.dashboard' , compact('totalSchools', 'totalTeachers', 'totalStudents'));
    }

       public function studentDashboard()
    {
        dd("student dashboard");
        // $schools = School::all(); // No tenant filtering; super admin sees all schools


        // $totalSchools = School::count();
        // $totalTeachers = Teacher::count();
        // $totalStudents = Student::count();

        // return view('super_admin.dashboard' , compact('totalSchools', 'totalTeachers', 'totalStudents'));
    }

       public function teacherDashboard()
    {
        dd("teacher dashboard");
        // $schools = School::all(); // No tenant filtering; super admin sees all schools


        // $totalSchools = School::count();
        // $totalTeachers = Teacher::count();
        // $totalStudents = Student::count();

        // return view('super_admin.dashboard' , compact('totalSchools', 'totalTeachers', 'totalStudents'));
    }

    // Manage all schools
    public function manageSchools()
    {
        // Fetch all schools

        // Return view with schools
        return view('super_admin.schools.index', compact('schools'));
    }

    // Optional: create a new school
    public function createSchool()
    {
        return view('super_admin.schools.create');
    }

    public function storeSchool(Request $request)
    {
        // Validate and store new school
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
        ]);

        School::create($request->all());

        return redirect()->route('super_admin.manageSchools')->with('success', 'School created successfully.');
    }
}
