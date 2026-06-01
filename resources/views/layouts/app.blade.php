<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Data Mahasiswa')</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- SweetAlert2 for Toast -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex" x-data="{ sidebarOpen: false }">

    <!-- Mobile overlay -->
    <div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 z-20 bg-black bg-opacity-50 lg:hidden" @click="sidebarOpen = false"></div>

    <!-- Sidebar -->
    @auth
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-30 w-64 bg-gray-900 text-white flex flex-col transition-transform duration-300 lg:translate-x-0 lg:static lg:inset-auto">
        <div class="h-16 flex items-center justify-between px-6 border-b border-gray-800">
            <h1 class="text-xl font-bold"><i class="fa-solid fa-graduation-cap text-blue-500 mr-2"></i> Sisfo<span class="text-blue-500">Mhs</span></h1>
            <button @click="sidebarOpen = false" class="lg:hidden text-gray-400 hover:text-white">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>
        <nav class="flex-1 py-4 overflow-y-auto">
            <ul class="space-y-1 px-3">
                <li>
                    <a href="{{ route('dashboard') }}" class="flex items-center px-3 py-2.5 rounded-lg hover:bg-gray-800 {{ request()->routeIs('dashboard') ? 'bg-blue-600 hover:bg-blue-700 text-white' : 'text-gray-300 hover:text-white' }} transition">
                        <i class="fa-solid fa-chart-line w-6"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('mahasiswa.index') }}" class="flex items-center px-3 py-2.5 rounded-lg hover:bg-gray-800 {{ request()->routeIs('mahasiswa.*') ? 'bg-blue-600 hover:bg-blue-700 text-white' : 'text-gray-300 hover:text-white' }} transition">
                        <i class="fa-solid fa-users w-6"></i>
                        <span>Data Mahasiswa</span>
                    </a>
                </li>

            </ul>
        </nav>
        <div class="p-4 border-t border-gray-800">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center px-3 py-2.5 bg-red-600/10 text-red-500 hover:bg-red-600 hover:text-white rounded-lg transition duration-200">
                    <i class="fa-solid fa-right-from-bracket w-6"></i> Logout
                </button>
            </form>
        </div>
    </aside>
    @endauth

    <!-- Main Content -->
    <main class="flex-1 flex flex-col min-w-0 overflow-hidden">
        <!-- Top header if logged in -->
        @auth
        <header class="h-16 bg-white shadow-sm flex items-center justify-between px-4 lg:px-6 z-10">
            <div class="flex items-center">
                <button @click="sidebarOpen = true" class="text-gray-500 hover:text-gray-700 focus:outline-none lg:hidden mr-4">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
                <div class="text-gray-800 text-lg font-bold truncate">
                    @yield('header')
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <div class="flex items-center space-x-3 cursor-pointer hover:bg-gray-50 p-2 rounded-lg transition">
                    <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-sm">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <span class="hidden md:block text-sm font-medium text-gray-700">{{ Auth::user()->name }}</span>
                    <i class="fa-solid fa-chevron-down text-xs text-gray-400 hidden md:block"></i>
                </div>
            </div>
        </header>
        @endauth
        
        <div class="p-4 lg:p-6 flex-1 overflow-y-auto">
            <!-- Flash Messages -->
            @if(session('success'))
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: '{{ session('success') }}',
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true
                        });
                    });
                </script>
            @endif

            @if(session('error'))
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'error',
                            title: '{{ session('error') }}',
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true
                        });
                    });
                </script>
            @endif

            @if($errors->any())
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'error',
                            title: 'Terdapat kesalahan pada input form!',
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true
                        });
                    });
                </script>
            @endif

            @yield('content')
        </div>
    </main>

</body>
</html>
