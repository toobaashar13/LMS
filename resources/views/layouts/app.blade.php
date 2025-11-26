<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'School Management')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans min-h-screen flex flex-col">

    <!-- Navbar -->
    <nav class="bg-white shadow p-4">
        <div class="container mx-auto flex justify-between items-center">
            <a href="{{ route('super_admin.dashboard') }}" class="text-2xl font-bold text-blue-600">Dashboard</a>
            <div class="space-x-4">
                <a href="{{ route('super_admin.schools.index') }}" class="px-3 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Schools</a>
                <form method="POST" action="{{ route('super_admin.logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="px-3 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Main content -->
    <main class="flex-1 container mx-auto p-6">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white shadow p-4 mt-auto">
        <div class="text-center text-gray-500">
            &copy; {{ date('Y') }} School Management System
        </div>
    </footer>

</body>
</html>
