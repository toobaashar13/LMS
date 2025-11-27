@extends('layouts.app')

@section('title', 'Manage Schools')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-blue-600">Schools List</h1>
    <a href="{{ route('super_admin.schools.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">Add New School</a>
</div>

<table class="min-w-full bg-white border rounded shadow">
    <thead>
        <tr class="bg-gray-100">
            <th class="border px-4 py-2">ID</th>
            <th class="border px-4 py-2">Name</th>
            <th class="border px-4 py-2">City</th>
            <th class="border px-4 py-2">Principal</th>
            <th class="border px-4 py-2">Status</th>
            <th class="border px-4 py-2">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($schools as $school)
        <tr class="hover:bg-gray-50">
            <td class="border px-4 py-2">{{ $school->id }}</td>
            <td class="border px-4 py-2">{{ $school->name }}</td>
            <td class="border px-4 py-2">{{ $school->city }}</td>
            <td class="border px-4 py-2">{{ $school->principal_name }}</td>
            <td class="border px-4 py-2 text-center">
                @if($school->status)
                    <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-sm">Active</span>
                @else
                    <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-sm">Inactive</span>
                @endif
            </td>
            <td class="border px-4 py-2 space-x-2">
                <a href="{{ route('super_admin.schools.edit', $school->id) }}" class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 transition">Edit</a>
                
                <a href="{{ route('super_admin.schools.show', $school->id) }}" class="bg-gray-500 text-white px-3 py-1 rounded hover:bg-gray-600 transition">View</a>
                
                <form action="{{ route('super_admin.schools.toggle', $school->id) }}" method="POST" class="inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" 
                        class="{{ $school->status ? 'bg-red-500 hover:bg-red-600' : 'bg-green-500 hover:bg-green-600' }} 
                        text-white px-3 py-1 rounded transition">
                        {{ $school->status ? 'Deactivate' : 'Activate' }}
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
