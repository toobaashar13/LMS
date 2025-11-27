@extends('layouts.app')

@section('title', 'Add New School')

@section('content')
<div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-6 text-blue-600">Add New School</h2>

    @if ($errors->any())
        <div class="mb-4 bg-red-100 text-red-700 p-4 rounded">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>- {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('super_admin.schools.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block font-semibold mb-1">School Name</label>
                <input type="text" name="name" value="{{ old('name') }}" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-400" required>
            </div>

            <div>
                <label class="block font-semibold mb-1">Address</label>
                <input type="text" name="address" value="{{ old('address') }}" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-400" required>
            </div>

            <div>
                <label class="block font-semibold mb-1">City</label>
                <input type="text" name="city" value="{{ old('city') }}" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-400" required>
            </div>

            <div>
                <label class="block font-semibold mb-1">Province</label>
                <input type="text" name="province" value="{{ old('province') }}" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-400" required>
            </div>

            <div>
                <label class="block font-semibold mb-1">Postal Code</label>
                <input type="text" name="postal_code" value="{{ old('postal_code') }}" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-400" required>
            </div>

            <div>
                <label class="block font-semibold mb-1">Phone Number</label>
                <input type="text" name="phone_number" value="{{ old('phone_number') }}" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-400" required>
            </div>

            <div>
                <label class="block font-semibold mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-400" required>
            </div>

            <div>
                <label class="block font-semibold mb-1">Principal Name</label>
                <input type="text" name="principal_name" value="{{ old('principal_name') }}" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-400" required>
            </div>

            <div>
                <label class="block font-semibold mb-1">Established Year</label>
                <input type="number" name="established_year" value="{{ old('established_year') }}" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-400" required>
            </div>

            <div>
                <label class="block font-semibold mb-1">Website</label>
                <input type="text" name="website" value="{{ old('website') }}" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-400" required>
            </div>
        </div>

        <div class="mt-6">
            <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600 transition">
                Add School
            </button>
            <a href="{{ route('super_admin.schools.index') }}" class="ml-4 text-gray-600 hover:underline">Cancel</a>
        </div>
    </form>
</div>
@endsection
