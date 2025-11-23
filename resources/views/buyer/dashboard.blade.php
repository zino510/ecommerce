@extends('layouts.app')

@section('title', 'Dashboard - E-Shop')

@section('content')
<style>
    .buyer-dashboard {
        padding: 24px 0;
    }

    .welcome-card {
        background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
        color: white;
        padding: 32px;
        border-radius: 12px;
        margin-bottom: 32px;
    }

    .welcome-card h1 {
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .welcome-card p {
        font-size: 16px;
        opacity: 0.9;
        margin-bottom: 20px;
    }

    .welcome-actions {
        display: flex;
        gap: 12px;
    }

    .btn {
        padding: 10px 20px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-block;
        font-size: 14px;
    }

    .btn-primary {
        background: white;
        color: #2563eb;
    }

    .btn-primary:hover {
        background: #f0f4ff;
    }

    .btn-outline {
        border: 2px solid white;
        color: white;
        background: transparent;
    }

    .btn-outline:hover {
        background: rgba(255, 255, 255, 0.1);
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 32px;
    }

    .stat-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 20px;
        text-align: center;
    }

    .stat-icon {
        font-size: 28px;
        margin-bottom: 12px;
    }

    .stat-value {
        font-size: 24px;
        font-weight: 700;
        color: #1f2937;
        margin: 8px 0;
    }

    .stat-label {
        font-size: 12px;
        color: #6b7280;
        font-weight: 500;
    }

    .dashboard-content {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 24px;
    }

    .dashboard-section {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 24px;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 2px solid #f3f4f6;
    }

    .section-header h2 {
        font-size: 18px;
        font-weight: 700;
        color: #1f2937;
        margin: 0;
    }

    .section-header a {
        color: #2563eb;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
    }

    .section-header a:hover {
        text-decoration: underline;
    }

    .order-item {
        padding: 16px;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        margin-bottom: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 0.3s;
    }

    .order-item:hover {
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .order-info h3 {
        font-size: 14px;
        font-weight: 600;
        color: #1f2937;
        margin: 0 0 4px 0;
    }

    .order-info p {
        font-size: 12px;
        color: #6b7280;
        margin: 0;
    }

    .order-status {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
    }

    .order-status.pending {
        background: #fef3c7;
        color: #92400e;
    }

    .order-status.processing {
        background: #dbeafe;
        color: #1e40af;
    }

    .order-status.shipped {
        background: #e0e7ff;
        color: #3730a3;
    }

    .order-status.delivered {
        background: #dcfce7;
        color: #166534;
    }

    .sidebar {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .sidebar-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 20px;
    }

    .sidebar-card h3 {
        font-size: 16px;
        font-weight: 700;
        margin: 0 0 16px 0;
        color: #1f2937;
    }

    .quick-links {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .quick-link {
        padding: 10px 12px;
        background: #f9fafb;
        border-radius: 6px;
        text-decoration: none;
        color: #2563eb;
        font-weight: 500;
        transition: all 0.3s;
        border-left: 3px solid transparent;
    }

    .quick-link:hover {
        background: #f0f4ff;
        border-left-color: #2563eb;
    }

    @media (max-width: 768px) {
        .dashboard-content {
            grid-template-columns: 1fr;
        }

        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .welcome-actions {
            flex-direction: column;
        }

        .btn {
            width: 100%;
            text-align: center;
        }
    }
</style>

<div class="buyer-dashboard">
    <!-- Welcome Card -->
    <div class="welcome-card">
        <h1>👋 Selamat datang, {{ Auth::user()->name }}!</h1>
        <p>Kelola pesanan, wishlist, dan preferensi belanja Anda di sini</p>
        <div class="welcome-actions">
            <a href="{{ route('products.index') }}" class="btn btn-primary">
                <i class="fas fa-shopping-bag"></i> Mulai Belanja
            </a>
            <a href="{{ route('order.index') }}" class="btn btn-outline">
                <i class="fas fa-box"></i> Lihat Pesanan
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">🛒</div>
            <div class="stat-value">{{ $cartCount ?? 0 }}</div>
            <div class="stat-label">Item di Keranjang</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">❤️</div>
            <div class="stat-value">{{ $wishlistCount ?? 0 }}</div>
            <div class="stat-label">Item Wishlist</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">📦</div>
            <div class="stat-value">{{ $totalOrders ?? 0 }}</div>
            <div class="stat-label">Total Pesanan</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">⏳</div>
            <div class="stat-value">{{ $pendingOrders ?? 0 }}</div>
            <div class="stat-label">Pesanan Menunggu</div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="dashboard-content">
        <!-- Recent Orders -->
        <div class="dashboard-section">
            <div class="section-header">
                <h2>📦 Pesanan Terbaru</h2>
                <a href="{{ route('order.index') }}">Lihat Semua</a>
            </div>

            @if ($recentOrders && $recentOrders->count() > 0)
                @foreach ($recentOrders as $order)
                    <a href="{{ route('order.show', $order) }}" style="text-decoration: none; color: inherit;">
                        <div class="order-item">
                            <div class="order-info">
                                <h3>Pesanan #{{ $order->order_number }}</h3>
                                <p>{{ $order->created_at->format('d M Y') }} • {{ $order->items()->count() }} item</p>
                            </div>
                            <span class="order-status {{ strtolower($order->status ?? 'pending') }}">
                                {{ match($order->status) {
                                    'pending' => 'Menunggu Pembayaran',
                                    'processing' => 'Diproses',
                                    'shipped' => 'Dikirim',
                                    'delivered' => 'Terkirim',
                                    'cancelled' => 'Dibatalkan',
                                    default => 'Pending'
                                } }}
                            </span>
                        </div>
                    </a>
                @endforeach
            @else
                <div style="padding: 32px; text-align: center; color: #6b7280;">
                    <p style="margin: 0;">Belum ada pesanan. <a href="{{ route('products.index') }}" style="color: #2563eb;">Mulai belanja sekarang</a></p>
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="sidebar">
            <!-- Quick Actions -->
            <div class="sidebar-card">
                <h3>⚡ Aksi Cepat</h3>
                <div class="quick-links">
                    <a href="{{ route('products.index') }}" class="quick-link">
                        <i class="fas fa-shopping-bag"></i> Jelajahi Produk
                    </a>
                    <a href="{{ route('wishlist.index') }}" class="quick-link">
                        <i class="fas fa-heart"></i> Wishlist ({{ Auth::user()->wishlist?->items()->count() ?? 0 }})
                    </a>
                    <a href="{{ route('cart.index') }}" class="quick-link">
                        <i class="fas fa-shopping-cart"></i> Keranjang
                    </a>
                    <a href="{{ route('profile.edit') }}" class="quick-link">
                        <i class="fas fa-user"></i> Edit Profil
                    </a>
                </div>
            </div>

            <!-- Wishlist Preview -->
            <div class="sidebar-card">
                <h3>❤️ Wishlist Anda</h3>
                @if (Auth::user()->wishlist?->items()->count() > 0)
                    @foreach (Auth::user()->wishlist->items()->take(3)->get() as $item)
                        <div style="padding-bottom: 12px; margin-bottom: 12px; border-bottom: 1px solid #f3f4f6;">
                            <div style="font-size: 13px; font-weight: 500; color: #1f2937; margin-bottom: 4px;">
                                {{ $item->product?->title }}
                            </div>
                            <div style="font-size: 12px; color: #6b7280;">
                                Rp {{ number_format($item->product?->price, 0, ',', '.') }}
                            </div>
                        </div>
                    @endforeach
                    <a href="{{ route('wishlist.index') }}" style="color: #2563eb; text-decoration: none; font-size: 14px; font-weight: 600;">
                        Lihat Semua Wishlist →
                    </a>
                @else
                    <p style="color: #6b7280; font-size: 14px; margin: 0;">Belum ada item di wishlist</p>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
