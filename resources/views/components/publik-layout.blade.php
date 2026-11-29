@props(['title' => null])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ? $title . ' — ' : '' }}T4 Photo</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#FAF8F5] text-gray-800">

    <!-- Navbar Publik -->
    <nav class="bg-white border-b border-[#F5EFE6] shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <span class="text-xl font-bold text-amber-800 tracking-tight">T4 Photo</span>
                </a>

                <!-- Nav Links -->
                <div class="flex items-center gap-6">
                    <a href="{{ route('katalog.index') }}"
                       class="text-sm font-medium transition-colors
                              {{ request()->routeIs('home', 'katalog.*') ? 'text-amber-800 font-semibold' : 'text-gray-600 hover:text-amber-800' }}">
                        Katalog Fotografer
                    </a>

                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="text-sm font-medium bg-amber-800 text-white px-4 py-2 rounded-lg hover:bg-amber-900 transition-colors">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="text-sm font-medium text-gray-600 hover:text-amber-800 transition-colors">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                           class="text-sm font-medium bg-amber-800 text-white px-4 py-2 rounded-lg hover:bg-amber-900 transition-colors">
                            Daftar
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
            <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg text-sm">
                {{ session('success') }}
            </div>
        </div>
    @endif
    @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
            <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg text-sm">
                {{ session('error') }}
            </div>
        </div>
    @endif

    <!-- Page Content -->
    <main class="min-h-screen">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-[#F5EFE6] mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 text-center text-sm text-gray-500">
            &copy; {{ date('Y') }} T4 Photo. Semua hak dilindungi.
        </div>
    </footer>

</body>
</html>
