<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Camera Rental System')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex space-x-7">
                    <div>
                        <a href="{{ route('dashboard') }}" class="flex items-center py-4 px-2">
                            <span class="font-semibold text-gray-800 text-lg">Camera Rental System</span>
                        </a>
                    </div>
                </div>
                <div class="hidden md:flex items-center space-x-3">
                    <a href="{{ route('dashboard') }}" class="py-2 px-4 text-gray-700 hover:text-blue-600 transition duration-300">Dashboard</a>
                    <a href="{{ route('cameras.index') }}" class="py-2 px-4 text-gray-700 hover:text-blue-600 transition duration-300">Cameras</a>
                    <a href="{{ route('customers.index') }}" class="py-2 px-4 text-gray-700 hover:text-blue-600 transition duration-300">Customers</a>
                    <span class="py-2 px-4 text-gray-600 border-l border-gray-300">
                        Welcome, <span class="font-semibold text-gray-800">{{ Auth::user()->name }}</span>
                    </span>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="py-2 px-4 text-gray-700 hover:text-red-600 transition duration-300">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 py-8">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
