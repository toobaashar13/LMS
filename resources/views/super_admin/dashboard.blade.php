@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<h1 class="text-3xl font-bold mb-6 text-gray-700">Welcome, Super Admin!</h1>

<!-- Quick Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="bg-white p-6 rounded-lg shadow flex items-center justify-between">
        <div>
            <p class="text-gray-500">Total Schools</p>
            <p class="text-2xl font-bold text-blue-600">{{ $totalSchools ?? 0 }}</p>
        </div>
        <div class="text-blue-500 text-3xl">
            <i class="fas fa-school"></i>
        </div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow flex items-center justify-between">
        <div>
            <p class="text-gray-500">Total Teachers</p>
            <p class="text-2xl font-bold text-green-600">{{ $totalTeachers ?? 0 }}</p>
        </div>
        <div class="text-green-500 text-3xl">
            <i class="fas fa-chalkboard-teacher"></i>
        </div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow flex items-center justify-between">
        <div>
            <p class="text-gray-500">Total Students</p>
            <p class="text-2xl font-bold text-purple-600">{{ $totalStudents ?? 0 }}</p>
        </div>
        <div class="text-purple-500 text-3xl">
            <i class="fas fa-user-graduate"></i>
        </div>
    </div>
</div>

<!-- Quick Links -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <a href="{{ route('super_admin.schools.index') }}" class="bg-blue-500 text-white p-6 rounded-lg shadow hover:bg-blue-600">
        Manage Schools
    </a>
    <a href="#" class="bg-green-500 text-white p-6 rounded-lg shadow hover:bg-green-600">
        Manage Teachers
    </a>
    <a href="#" class="bg-purple-500 text-white p-6 rounded-lg shadow hover:bg-purple-600">
        Manage Students
    </a>
</div>
@endsection
