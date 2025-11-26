@extends('layouts.app')

@section('title', 'Super Admin Login')

@section('content')
<div class="flex items-center justify-center min-h-screen bg-gray-100">
    <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md">
        <h2 class="text-2xl font-bold text-center text-blue-600 mb-6">Super Admin Login</h2>

        {{-- Display errors --}}
        @if ($errors->any())
            <div class="mb-4 text-red-600 text-center">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Login Form --}}
        <form method="POST" action="{{ route('super_admin.login.submit') }}">
            @csrf {{-- CSRF token --}}
            
            <div class="mb-4">
                <label class="block mb-1 font-semibold">Email</label>
                <input 
                    type="email" 
                    name="email" 
                    placeholder="Enter your email" 
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" 
                    value="{{ old('email') }}" 
                    required 
                    autofocus
                >
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-semibold">Password</label>
                <input 
                    type="password" 
                    name="password" 
                    placeholder="Enter your password" 
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" 
                    required
                >
            </div>

            <button type="submit" class="w-full bg-blue-500 text-white py-2 rounded hover:bg-blue-600 transition duration-200">
                Login
            </button>
        </form>
    </div>
</div>
@endsection
