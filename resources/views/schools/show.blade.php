@extends('layouts.app')

@section('title', 'School Details')

@section('content')
<div class="bg-white shadow rounded p-6">
    <h1 class="text-2xl font-bold text-blue-600 mb-4">School Details</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <strong>Name:</strong>
            <p>{{ $school->name }}</p>
        </div>
        <div>
            <strong>Address:</strong>
            <p>{{ $school->address }}</p>
        </div>
        <div>
            <strong>City:</strong>
            <p>{{ $school->city }}</p>
        </div>
        <div>
            <strong>Province:</strong>
            <p>{{ $school->province }}</p>
        </div>
        <div>
            <strong>Postal Code:</strong>
            <p>{{ $school->postal_code }}</p>
        </div>
        <div>
            <strong>Phone Number:</strong>
            <p>{{ $school->phone_number }}</p>
        </div>
        <div>
            <strong>Email:</strong>
            <p>{{ $school->email }}</p>
        </div>
        <div>
            <strong>Principal Name:</strong>
            <p>{{ $school->principal_name }}</p>
        </div>
        <div>
            <strong>Established Year:</strong>
            <p>{{ $school->established_year }}</p>
        </div>
        <div>
            <strong>Website:</strong>
            <p><a href="{{ $school->website }}" class="text-blue-600 hover:underline" target="_blank">{{ $school->website }}</a></p>
        </div>
        <div>
            <strong>Status:</strong>
            <p>
                @if($school->status)
                    <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-sm">Active</span>
                @else
                    <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-sm">Inactive</span>
                @endif
            </p>
        </div>
    </div>

    <div class="mt-6">
        <a href="{{ route('super_admin.schools.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition">Back to Schools</a>
        <a href="{{ route('super_admin.schools.edit', $school->id) }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">Edit School</a>
    </div>
</div>
@endsection
