@extends('layouts.app')

@section('title', 'Add New Teacher')

@section('content')
<div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-2xl font-bold mb-6 text-blue-600">Add New Teacher</h1>

    <form action="{{ route('super_admin.teachers.store') }}" method="POST" class="space-y-4">
        @csrf

        {{-- School --}}
        <div>
            <label class="block font-medium mb-1">School</label>
            <select name="school_id" class="w-full border px-3 py-2 rounded">
                <option value="">Select School</option>
                @foreach($schools as $school)
                    <option value="{{ $school->id }}" {{ old('school_id') == $school->id ? 'selected' : '' }}>
                        {{ $school->name }}
                    </option>
                @endforeach
            </select>
            @error('school_id') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>

        {{-- First Name --}}
        <div>
            <label class="block font-medium mb-1">First Name</label>
            <input type="text" name="first_name" value="{{ old('first_name') }}" class="w-full border px-3 py-2 rounded">
            @error('first_name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>

        {{-- Last Name --}}
        <div>
            <label class="block font-medium mb-1">Last Name</label>
            <input type="text" name="last_name" value="{{ old('last_name') }}" class="w-full border px-3 py-2 rounded">
            @error('last_name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>

        {{-- CNIC --}}
        <div>
            <label class="block font-medium mb-1">CNIC</label>
            <input type="text" name="cnic_number" value="{{ old('cnic_number') }}" class="w-full border px-3 py-2 rounded">
            @error('cnic_number') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>

        {{-- Email --}}
        <div>
            <label class="block font-medium mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="w-full border px-3 py-2 rounded">
            @error('email') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>

        {{-- Phone --}}
        <div>
            <label class="block font-medium mb-1">Phone Number</label>
            <input type="text" name="phone_number" value="{{ old('phone_number') }}" class="w-full border px-3 py-2 rounded">
            @error('phone_number') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>

        {{-- Address --}}
        <div>
            <label class="block font-medium mb-1">Address</label>
            <input type="text" name="address" value="{{ old('address') }}" class="w-full border px-3 py-2 rounded">
            @error('address') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>

        {{-- City --}}
        <div>
            <label class="block font-medium mb-1">City</label>
            <input type="text" name="city" value="{{ old('city') }}" class="w-full border px-3 py-2 rounded">
            @error('city') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>

        {{-- Province --}}
        <div>
            <label class="block font-medium mb-1">Province</label>
            <input type="text" name="province" value="{{ old('province') }}" class="w-full border px-3 py-2 rounded">
            @error('province') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>

        {{-- Postal Code --}}
        <div>
            <label class="block font-medium mb-1">Postal Code</label>
            <input type="text" name="postal_code" value="{{ old('postal_code') }}" class="w-full border px-3 py-2 rounded">
            @error('postal_code') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>

        {{-- Submit --}}
        <div>
            <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600">
                Create Teacher
            </button>
        </div>
    </form>
</div>
@endsection
