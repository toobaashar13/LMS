<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'School Management')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <!-- Google Fonts: Nunito Sans & Open Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;600;700;800;900&family=Open+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Nunito Sans', 'Open Sans', sans-serif;
        }
    </style>
</head>
<body class="flex h-screen bg-gray-100">

    {{-- Sidebar --}}
    <aside class="w-64 bg-white shadow flex flex-col">
        <div class="p-6">
            <a href="{{ url('/') }}" class="text-2xl font-bold text-blue-600">LMS</a>
        </div>

        <nav class="flex-1 px-4 space-y-2">
            {{-- Super Admin Links --}}
            @auth('super_admin')
                <a href="{{ route('super_admin.dashboard') }}" class="block px-4 py-2 rounded hover:bg-blue-100">Dashboard</a>
                <a href="{{ route('super_admin.schools.index') }}" class="block px-4 py-2 rounded hover:bg-blue-100">Schools</a>
                 <a href="{{ route('super_admin.teachers.index') }}" class="block px-4 py-2 rounded hover:bg-blue-100">Teachers</a>
                <form method="POST" action="{{ route('super_admin.logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 rounded hover:bg-red-100">Logout</button>
                </form>
            @endauth

            {{-- School Admin Links --}}
            @auth('school_admin')
                <a href="{{ route('school_admin.dashboard') }}" class="block px-4 py-2 rounded hover:bg-green-100">Dashboard</a>
                <a href="{{ route('school_admin.students') }}" class="block px-4 py-2 rounded hover:bg-green-100">Students</a>
                <a href="{{ route('school_admin.teachers') }}" class="block px-4 py-2 rounded hover:bg-green-100">Teachers</a>
                <form method="POST" action="{{ route('school_admin.logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 rounded hover:bg-red-100">Logout</button>
                </form>
            @endauth

            {{-- Teacher Links --}}
            @auth('teacher')
                <a href="{{ route('teacher.dashboard') }}" class="block px-4 py-2 rounded hover:bg-purple-100">Dashboard</a>
                <a href="{{ route('teacher.classes') }}" class="block px-4 py-2 rounded hover:bg-purple-100">My Classes</a>
                <form method="POST" action="{{ route('teacher.logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 rounded hover:bg-red-100">Logout</button>
                </form>
            @endauth

            {{-- Student Links --}}
            @auth('student')
                <a href="{{ route('student.dashboard') }}" class="block px-4 py-2 rounded hover:bg-yellow-100">Dashboard</a>
                <a href="{{ route('student.courses') }}" class="block px-4 py-2 rounded hover:bg-yellow-100">My Courses</a>
                <a href="{{ route('student.grades') }}" class="block px-4 py-2 rounded hover:bg-yellow-100">My Grades</a>
                <form method="POST" action="{{ route('student.logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 rounded hover:bg-red-100">Logout</button>
                </form>
            @endauth

            {{-- Parent Links --}}
            @auth('parent')
                <a href="{{ route('parent.dashboard') }}" class="block px-4 py-2 rounded hover:bg-pink-100">Dashboard</a>
                <a href="{{ route('parent.child_progress') }}" class="block px-4 py-2 rounded hover:bg-pink-100">Child Progress</a>
                <form method="POST" action="{{ route('parent.logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 rounded hover:bg-red-100">Logout</button>
                </form>
            @endauth
        </nav>
    </aside>

    {{-- Main Content --}}
    <div class="flex-1 p-6 overflow-auto">
        @yield('content')
    </div>

     {{-- SweetAlert Flash Messages --}}
    @if(session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: "{{ session('success') }}",
                timer: 2000,
                showConfirmButton: false
            });
        </script>
    @endif

    @if(session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: "{{ session('error') }}",
                timer: 2000,
                showConfirmButton: false
            });
        </script>
    @endif

</body>
</html>
