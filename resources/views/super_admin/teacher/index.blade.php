@extends('layouts.app')

@section('title', 'Teachers List')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-blue-600">Teachers List</h1>
    <a href="{{ route('super_admin.teachers.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Add New Teacher</a>
</div>

<table class="min-w-full bg-white border rounded shadow">
    <thead>
        <tr class="bg-gray-100">
            <th class="border px-4 py-2">ID</th>
            <th class="border px-4 py-2">Name</th>
            <th class="border px-4 py-2">Email</th>
            <th class="border px-4 py-2">Phone</th>
            <th class="border px-4 py-2">School</th>
            <th class="border px-4 py-2">Status</th>
            <th class="border px-4 py-2">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($teachers as $teacher)
        <tr>
            <td class="border px-4 py-2">{{ $teacher->id }}</td>
            <td class="border px-4 py-2">{{ $teacher->first_name }} {{ $teacher->last_name }}</td>
            <td class="border px-4 py-2">{{ $teacher->email }}</td>
            <td class="border px-4 py-2">{{ $teacher->phone_number }}</td>
            <td class="border px-4 py-2">{{ $teacher->tenant_id }}</td>
            <td class="border px-4 py-2">
                @if($teacher->status)
                    <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-sm">Active</span>
                @else
                    <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-sm">Inactive</span>
                @endif
            </td>
            <td class="border px-4 py-2 space-x-2">
                <a href="{{ route('super_admin.teachers.edit', $teacher->id) }}" class="text-blue-600 hover:underline">Edit</a>
                <a href="{{ route('super_admin.teachers.show', $teacher->id) }}" class="text-purple-600 hover:underline">View</a>
                <form action="{{ route('super_admin.teachers.toggle', $teacher->id) }}" method="POST" class="inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="text-red-600 hover:underline">Toggle Status</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
