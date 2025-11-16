<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'E-Shop - Jual Beli Barang Bekas')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #2563eb;
            --primary-dark: #1e40af;
            --secondary: #f97316;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-900: #111827;
            --success: #10b981;
            --danger: #ef4444;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', 'Cantarell', sans-serif;
            color: var(--gray-700);
            background-color: #ffffff;
            line-height: 1.5;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 16px;
        }

        /* ===== NAVBAR ===== */
        nav {
            background: white;
            border-bottom: 1px solid var(--gray-200);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        nav .navbar-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 0;
        }

        nav .logo {
            font-size: 22px;
            font-weight: 700;
            color: var(--primary);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: opacity 0.3s;
        }

        nav .logo:hover {
            opacity: 0.8;
        }

        nav .logo i {
            font-size: 28px;
        }

        /* Navbar Center - Search & Menu */
        nav .navbar-center {
            display: flex;
            align-items: center;
            gap: 24px;
            flex: 1;
            margin: 0 40px;
        }

        nav .navbar-menu {
            display: flex;
            list-style: none;
            gap: 32px;
        }

        nav .navbar-menu a {
            text-decoration: none;
            color: var(--gray-600);
            font-weight: 500;
            font-size: 14px;
            transition: color 0.3s;
            position: relative;
        }

        nav .navbar-menu a:hover {
            color: var(--primary);
        }

        nav .navbar-menu a::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: width 0.3s;
        }

        nav .navbar-menu a:hover::after {
            width: 100%;
        }

        /* Navbar Right */
        nav .navbar-right {
            display: flex;
            align-items: center;
            gap: 24px;
        }

        nav .icon-btn {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 20px;
            color: var(--gray-600);
            transition: color 0.3s;
            position: relative;
            padding: 8px;
        }

        nav .icon-btn:hover {
            color: var(--primary);
        }

        nav .icon-btn .badge {
            position: absolute;
            top: 0;
            right: 0;
            background: var(--danger);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
        }

        nav .user-dropdown {
            position: relative;
        }

        nav .user-dropdown-toggle {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            padding: 8px 16px;
            border-radius: 6px;
            transition: background 0.3s;
        }

        nav .user-dropdown-toggle:hover {
            background: var(--gray-100);
        }

        nav .user-dropdown-menu {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            background: white;
            border: 1px solid var(--gray-200);
            border-radius: 8px;
            min-width: 220px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            list-style: none;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s;
            transform: translateY(-10px);
        }

        nav .user-dropdown.active .user-dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        nav .user-dropdown-menu li {
            border-bottom: 1px solid var(--gray-100);
        }

        nav .user-dropdown-menu li:last-child {
            border-bottom: none;
        }

        nav .user-dropdown-menu a,
        nav .user-dropdown-menu button {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            padding: 12px 16px;
            background: none;
            border: none;
            text-align: left;
            color: var(--gray-700);
            text-decoration: none;
            cursor: pointer;
            transition: background 0.3s;
            font-size: 14px;
        }

        nav .user-dropdown-menu a:hover,
        nav .user-dropdown-menu button:hover {
            background: var(--gray-50);
            color: var(--primary);
        }

        nav .user-dropdown-menu button {
            color: var(--danger);
        }

        nav .user-dropdown-menu button:hover {
            color: var(--danger);
            background: #fee2e2;
        }

        /* Auth Button */
        nav .auth-btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            font-size: 14px;
            transition: background 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        nav .auth-btn:hover {
            background: var(--primary-dark);
        }

        /* ===== MAIN CONTENT ===== */
        main {
            min-height: calc(100vh - 200px);
            padding: 32px 0;
        }

        /* ===== FOOTER ===== */
        footer {
            background: var(--gray-900);
            color: white;
            padding: 48px 0 24px;
            margin-top: 80px;
        }

        footer .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 32px;
            margin-bottom: 32px;
        }

        footer h4 {
            font-size: 16px;
            margin-bottom: 16px;
            font-weight: 600;
        }

        footer ul {
            list-style: none;
        }

        footer ul li {
            margin-bottom: 12px;
        }

        footer a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s;
        }

        footer a:hover {
            color: white;
        }

        footer .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 24px;
            text-align: center;
            font-size: 14px;
            color: rgba(255,255,255,0.7);
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            nav .navbar-center {
                display: none;
            }

            nav .navbar-menu {
                gap: 16px;
            }

            nav .navbar-right {
                gap: 12px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav>
        <div class="container">
            <div class="navbar-content">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="logo">
                    <i class="fas fa-bag-shopping"></i>
                    <span>E-Shop</span>
                </a>

                <!-- Center Navigation -->
                <div class="navbar-center">
                    <ul class="navbar-menu">
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li><a href="{{ route('products.index') }}">Produk</a></li>
                    </ul>
                </div>

                <!-- Right Navigation -->
                <div class="navbar-right">
                    @auth
                        <button class="icon-btn" onclick="toggleWishlist()">
                            <i class="fas fa-heart"></i>
                            <span class="badge">0</span>
                        </button>
                        <a href="{{ route('cart.index') }}" class="icon-btn">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="badge">0</span>
                        </a>
                        <div class="user-dropdown" id="userDropdown">
                            <div class="user-dropdown-toggle" onclick="toggleUserDropdown()">
                                <i class="fas fa-user-circle" style="font-size: 24px;"></i>
                                <i class="fas fa-chevron-down" style="font-size: 12px;"></i>
                            </div>
                            <ul class="user-dropdown-menu">
                                <li><a href="{{ route('dashboard') }}"><i class="fas fa-th-large"></i> Dashboard</a></li>
                                <li><a href="{{ route('order.index') }}"><i class="fas fa-box"></i> Pesanan</a></li>
                                <li><a href="{{ route('profile.edit') }}"><i class="fas fa-user"></i> Profil</a></li>
                                <li><button onclick="showLogoutConfirm(event)"><i class="fas fa-sign-out-alt"></i> Logout</button></li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="auth-btn">Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-grid">
                <div>
                    <h4>Tentang E-Shop</h4>
                    <ul>
                        <li><a href="#">Tentang Kami</a></li>
                        <li><a href="#">Kebijakan Privasi</a></li>
                        <li><a href="#">Syarat & Ketentuan</a></li>
                        <li><a href="#">Hubungi Kami</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Jual Beli</h4>
                    <ul>
                        <li><a href="#">Cara Membeli</a></li>
                        <li><a href="#">Cara Menjual</a></li>
                        <li><a href="#">Metode Pembayaran</a></li>
                        <li><a href="#">Program Referral</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Customer Service</h4>
                    <ul>
                        <li><a href="#">Hubungi CS</a></li>
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#">Pengiriman</a></li>
                        <li><a href="#">Pengembalian</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Ikuti Kami</h4>
                    <ul>
                        <li><a href="#"><i class="fab fa-facebook"></i> Facebook</a></li>
                        <li><a href="#"><i class="fab fa-instagram"></i> Instagram</a></li>
                        <li><a href="#"><i class="fab fa-twitter"></i> Twitter</a></li>
                        <li><a href="#"><i class="fab fa-youtube"></i> YouTube</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 E-Shop. Semua hak dilindungi.</p>
            </div>
        </div>
    </footer>

    <!-- Hidden logout form -->
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <script>
        function toggleUserDropdown() {
            const dropdown = document.getElementById('userDropdown');
            dropdown.classList.toggle('active');
            document.addEventListener('click', function(event) {
                if (!dropdown.contains(event.target)) {
                    dropdown.classList.remove('active');
                }
            });
        }

        function showLogoutConfirm(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Keluar?',
                text: 'Apakah Anda yakin ingin keluar dari akun ini?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Keluar',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('logout-form').submit();
                }
            });
        }

        function toggleWishlist() {
            // Wishlist toggle functionality
        }
    </script>
</body>
</html>
