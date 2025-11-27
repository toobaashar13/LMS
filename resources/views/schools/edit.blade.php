@extends('layouts.app')

@section('title', 'Edit School')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-2xl font-bold text-blue-600 mb-6">Edit School</h1>

    @if ($errors->any())
        <div class="mb-4 bg-red-100 text-red-700 p-4 rounded">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('super_admin.schools.update', $school->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block font-semibold mb-1">School Name</label>
                <input type="text" name="name" value="{{ old('name', $school->name) }}" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-400" required>
            </div>

            <div>
                <label class="block font-semibold mb-1">City</label>
                <input type="text" name="city" value="{{ old('city', $school->city) }}" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-400" required>
            </div>

            <div class="md:col-span-2">
                <label class="block font-semibold mb-1">Address</label>
                <textarea name="address" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-400" required>{{ old('address', $school->address) }}</textarea>
            </div>

            <div>
                <label class="block font-semibold mb-1">Province</label>
                <input type="text" name="province" value="{{ old('province', $school->province) }}" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-400" required>
            </div>

            <div>
                <label class="block font-semibold mb-1">Postal Code</label>
                <input type="text" name="postal_code" value="{{ old('postal_code', $school->postal_code) }}" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-400" required>
            </div>

            <div>
                <label class="block font-semibold mb-1">Phone Number</label>
                <input type="text" name="phone_number" value="{{ old('phone_number', $school->phone_number) }}" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-400" required>
            </div>

            <div>
                <label class="block font-semibold mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $school->email) }}" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-400" required>
            </div>

            <div>
                <label class="block font-semibold mb-1">Principal Name</label>
                <input type="text" name="principal_name" value="{{ old('principal_name', $school->principal_name) }}" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-400" required>
            </div>

            <div>
                <label class="block font-semibold mb-1">Established Year</label>
                <input type="number" name="established_year" value="{{ old('established_year', $school->established_year) }}" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-400" required>
            </div>

            <div>
                <label class="block font-semibold mb-1">Website</label>
                <input type="text" name="website" value="{{ old('website', $school->website) }}" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-400">
            </div>
        </div>

        <div class="mt-6 flex space-x-3">
            <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600 transition">Update School</button>
            <a href="{{ route('super_admin.schools.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600 transition">Cancel</a>
        </div>
    </form>
</div>
@endsection
