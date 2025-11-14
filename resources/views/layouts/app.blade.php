<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'E-Shop - Jual Beli Barang Bekas')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --color-primary: #2563eb;
            --color-primary-dark: #1e40af;
            --color-secondary: #f97316;
            --color-gray-50: #f9fafb;
            --color-gray-100: #f3f4f6;
            --color-gray-200: #e5e7eb;
            --color-gray-700: #374151;
            --color-gray-900: #111827;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--color-gray-700);
            background-color: var(--color-gray-50);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Navigation */
        nav {
            background: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        nav .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
        }

        nav .logo {
            font-size: 24px;
            font-weight: 800;
            color: var(--color-primary);
            text-decoration: none;
        }

        nav .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
            align-items: center;
        }

        nav .nav-links a {
            text-decoration: none;
            color: var(--color-gray-700);
            font-weight: 500;
            transition: color 0.3s;
        }

        nav .nav-links a:hover {
            color: var(--color-primary);
        }

        /* Hero */
        .hero {
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            color: white;
            padding: 4rem 0;
            text-align: center;
        }

        .hero h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
            font-weight: 800;
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .search-form {
            max-width: 600px;
            margin: 0 auto;
            display: flex;
            gap: 0.5rem;
        }

        .search-form input {
            flex: 1;
            padding: 1rem;
            border: none;
            border-radius: 0.5rem;
            font-size: 1rem;
        }

        .search-form button {
            padding: 1rem 2rem;
            background: var(--color-secondary);
            color: white;
            border: none;
            border-radius: 0.5rem;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.3s;
        }

        .search-form button:hover {
            background: #ea580c;
        }

        /* Product Grid */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .product-card {
            background: white;
            border-radius: 0.75rem;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: all 0.3s;
            cursor: pointer;
        }

        .product-card:hover {
            box-shadow: 0 12px 24px rgba(0,0,0,0.15);
            transform: translateY(-4px);
        }

        .product-image {
            width: 100%;
            height: 200px;
            background: #e5e7eb;
            overflow: hidden;
            position: relative;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s;
        }

        .product-card:hover .product-image img {
            transform: scale(1.1);
        }

        .badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            padding: 0.5rem 1rem;
            border-radius: 2rem;
            font-size: 0.75rem;
            font-weight: 700;
            color: white;
        }

        .badge.new {
            background: #22c55e;
        }

        .badge.used {
            background: var(--color-secondary);
        }

        .product-info {
            padding: 1.5rem;
        }

        .product-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--color-gray-900);
            margin-bottom: 0.5rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-seller {
            font-size: 0.85rem;
            color: var(--color-gray-700);
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .stars {
            color: #fbbf24;
            font-size: 0.9rem;
            margin-bottom: 0.75rem;
        }

        .product-price {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--color-primary);
            margin-bottom: 1rem;
        }

        .product-stock {
            font-size: 0.85rem;
            color: var(--color-gray-600);
            margin-bottom: 1rem;
        }

        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            text-decoration: none;
            font-weight: 600;
            text-align: center;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            font-size: 0.95rem;
        }

        .btn-primary {
            background: var(--color-primary);
            color: white;
            width: 100%;
            margin-bottom: 0.5rem;
        }

        .btn-primary:hover {
            background: var(--color-primary-dark);
        }

        .btn-secondary {
            background: var(--color-secondary);
            color: white;
            width: 100%;
        }

        .btn-secondary:hover {
            background: #ea580c;
        }

        .btn-outline {
            border: 2px solid var(--color-gray-200);
            color: var(--color-gray-700);
            width: 100%;
        }

        .btn-outline:hover {
            border-color: var(--color-primary);
            color: var(--color-primary);
            background: var(--color-gray-50);
        }

        /* Footer */
        footer {
            background: var(--color-gray-900);
            color: white;
            padding: 3rem 0 1rem;
            margin-top: 4rem;
        }

        footer .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        footer h3 {
            font-size: 1rem;
            margin-bottom: 1rem;
            font-weight: 700;
        }

        footer ul {
            list-style: none;
        }

        footer ul li {
            margin-bottom: 0.75rem;
        }

        footer ul a {
            color: #d1d5db;
            text-decoration: none;
            transition: color 0.3s;
        }

        footer ul a:hover {
            color: white;
        }

        footer .footer-bottom {
            border-top: 1px solid #374151;
            padding-top: 2rem;
            text-align: center;
            color: #9ca3af;
        }

        /* Cart Badge */
        .cart-badge {
            background: var(--color-secondary);
            color: white;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 700;
            position: absolute;
            top: -8px;
            right: -8px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            nav .nav-links {
                gap: 1rem;
            }

            .hero h1 {
                font-size: 2rem;
            }

            .product-grid {
                grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
                gap: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav>
        <div class="container">
            <div class="navbar">
                <a href="{{ route('home') }}" class="logo">
                    <i class="fas fa-store"></i> E-Shop
                </a>
                <ul class="nav-links">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('home') }}">Produk</a></li>
                    <li><a href="{{ route('wishlist.index') }}">❤️ Wishlist</a></li>
                    <li>
                        <a href="{{ route('cart.index') }}" style="position: relative;">
                            🛒 Keranjang
                            <span class="cart-badge">{{ Auth::check() ? (Auth::user()->cart?->getTotalItems() ?? 0) : 0 }}</span>
                        </a>
                    </li>
                    @auth
                        <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li><a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a></li>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
                    @else
                        <li><a href="{{ route('login') }}">Login</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    @yield('content')

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div>
                    <h3>Tentang E-Shop</h3>
                    <p style="color: #d1d5db; line-height: 1.6;">E-Shop adalah platform terpercaya untuk jual beli barang bekas dengan kualitas terjamin dan harga terbaik.</p>
                </div>
                <div>
                    <h3>Kategori</h3>
                    <ul>
                        <li><a href="#">Elektronik</a></li>
                        <li><a href="#">Fashion</a></li>
                        <li><a href="#">Rumah</a></li>
                        <li><a href="#">Hobi</a></li>
                    </ul>
                </div>
                <div>
                    <h3>Bantuan</h3>
                    <ul>
                        <li><a href="#">Hubungi Kami</a></li>
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#">Kebijakan Privasi</a></li>
                        <li><a href="#">Syarat & Ketentuan</a></li>
                    </ul>
                </div>
                <div>
                    <h3>Ikuti Kami</h3>
                    <ul>
                        <li><a href="#"><i class="fab fa-facebook"></i> Facebook</a></li>
                        <li><a href="#"><i class="fab fa-twitter"></i> Twitter</a></li>
                        <li><a href="#"><i class="fab fa-instagram"></i> Instagram</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 E-Shop. Semua hak dilindungi. Dibuat dengan ❤️</p>
            </div>
        </div>
    </footer>

    @yield('scripts')
</body>
</html>
