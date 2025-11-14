<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'E-Commerce' }}</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50 text-gray-900">

    <!-- Navbar -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
            <a href="{{ route('home') }}" class="text-xl font-bold text-indigo-600">E-Shop</a>
            <div class="space-x-4">
                <a href="{{ route('home') }}" class="hover:text-indigo-600">Produk</a>
                <a href="{{ route('cart.index') }}" class="hover:text-indigo-600">Keranjang</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="hover:text-indigo-600">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="hover:text-indigo-600">Login</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main -->
    <main class="max-w-7xl mx-auto px-4 py-6">
        @yield('content')
    </main>

    <footer class="text-center py-6 border-t text-sm text-gray-500">
        © {{ date('Y') }} E-Shop — Dibuat dengan ❤️ pakai Laravel
    </footer>
</body>
</html>