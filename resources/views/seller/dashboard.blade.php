@extends('layouts.app')

@section('title', 'Seller Dashboard - E-Shop')

@section('content')
<style>
    .seller-dashboard {
        padding: 24px 0;
    }

    .dashboard-header {
        margin-bottom: 32px;
    }

    .welcome-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
        margin-bottom: 16px;
    }

    .welcome-actions {
        display: flex;
        gap: 12px;
        margin-top: 20px;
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
        background: #2563eb;
        color: white;
    }

    .btn-primary:hover {
        background: #1d4ed8;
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
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 20px;
        margin-bottom: 32px;
    }

    .stat-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 24px;
        display: flex;
        align-items: center;
        gap: 16px;
        transition: all 0.3s;
    }

    .stat-card:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        transform: translateY(-2px);
    }

    .stat-icon {
        font-size: 32px;
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: #f0f4ff;
    }

    .stat-card.blue .stat-icon {
        background: #dbeafe;
        color: #2563eb;
    }

    .stat-card.green .stat-icon {
        background: #dcfce7;
        color: #16a34a;
    }

    .stat-card.orange .stat-icon {
        background: #fed7aa;
        color: #f97316;
    }

    .stat-card.red .stat-icon {
        background: #fee2e2;
        color: #dc2626;
    }

    .stat-content h3 {
        font-size: 12px;
        color: #6b7280;
        font-weight: 500;
        margin: 0 0 4px 0;
    }

    .stat-value {
        font-size: 28px;
        font-weight: 700;
        color: #1f2937;
        margin: 0;
    }

    .dashboard-content {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 24px;
    }

    .dashboard-section {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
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

    .product-item, .order-item {
        padding: 16px 0;
        border-bottom: 1px solid #f3f4f6;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .product-item:last-child, .order-item:last-child {
        border-bottom: none;
    }

    .product-name {
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 4px;
    }

    .product-meta {
        font-size: 14px;
        color: #6b7280;
    }

    .product-stock {
        background: #f0f4ff;
        color: #2563eb;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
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
        border-radius: 12px;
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

<div class="seller-dashboard">
    <!-- Welcome Card -->
    <div class="welcome-card">
        <h1>👋 Selamat datang, {{ Auth::user()->name }}!</h1>
        <p>Kelola toko Anda dan tingkatkan penjualan dari sini</p>
        <div class="welcome-actions">
            <a href="{{ route('seller.products.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Produk
            </a>
            <a href="{{ route('seller.products.index') }}" class="btn btn-outline">
                <i class="fas fa-list"></i> Kelola Produk
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card blue">
            <div class="stat-icon"><i class="fas fa-box"></i></div>
            <div class="stat-content">
                <h3>Total Produk</h3>
                <p class="stat-value">{{ Auth::user()->products()->count() ?? 0 }}</p>
            </div>
        </div>

        <div class="stat-card green">
            <div class="stat-icon"><i class="fas fa-shopping-cart"></i></div>
            <div class="stat-content">
                <h3>Total Penjualan</h3>
                <p class="stat-value">{{ $totalOrders ?? 0 }}</p>
            </div>
        </div>

        <div class="stat-card orange">
            <div class="stat-icon"><i class="fas fa-dollar-sign"></i></div>
            <div class="stat-content">
                <h3>Total Revenue</h3>
                <p class="stat-value">Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="stat-card red">
            <div class="stat-icon"><i class="fas fa-clock"></i></div>
            <div class="stat-content">
                <h3>Pesanan Menunggu</h3>
                <p class="stat-value">{{ $pendingOrders ?? 0 }}</p>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="dashboard-content">
        <!-- Recent Products -->
        <div class="dashboard-section">
            <div class="section-header">
                <h2>📦 Produk Terbaru</h2>
                <a href="{{ route('seller.products.index') }}">Lihat Semua</a>
            </div>

            @if (Auth::user()->products()->count() > 0)
                @foreach (Auth::user()->products()->latest()->take(5)->get() as $product)
                    <div class="product-item">
                        <div>
                            <div class="product-name">{{ $product->title }}</div>
                            <div class="product-meta">
                                Rp {{ number_format($product->price, 0, ',', '.') }} • 
                                Stok: {{ $product->stock }}
                            </div>
                        </div>
                        <div style="display: flex; gap: 12px; align-items: center;">
                            <span class="product-stock">
                                {{ $product->status === 'published' ? '✓ Dipublikasikan' : 'Draft' }}
                            </span>
                            <a href="{{ route('seller.products.edit', $product) }}" 
                               style="color: #2563eb; text-decoration: none; font-size: 14px;">
                                Edit
                            </a>
                        </div>
                    </div>
                @endforeach
            @else
                <div style="padding: 32px; text-align: center; color: #6b7280;">
                    <p style="margin: 0;">Belum ada produk. <a href="{{ route('seller.products.create') }}" style="color: #2563eb;">Buat sekarang</a></p>
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="sidebar">
            <!-- Quick Actions -->
            <div class="sidebar-card">
                <h3>⚡ Aksi Cepat</h3>
                <div class="quick-links">
                    <a href="{{ route('seller.products.create') }}" class="quick-link">
                        <i class="fas fa-plus"></i> Tambah Produk
                    </a>
                    <a href="{{ route('seller.sales.index') }}" class="quick-link">
                        <i class="fas fa-chart-bar"></i> Lihat Penjualan
                    </a>
                    <a href="{{ route('profile.edit') }}" class="quick-link">
                        <i class="fas fa-user"></i> Edit Profil
                    </a>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="sidebar-card">
                <h3>📝 Pesanan Terbaru</h3>
                @if ($recentOrders && $recentOrders->count() > 0)
                    @foreach ($recentOrders->take(3) as $order)
                        <div style="padding-bottom: 12px; margin-bottom: 12px; border-bottom: 1px solid #f3f4f6;">
                            <div style="font-size: 12px; color: #6b7280; margin-bottom: 4px;">
                                Order #{{ $order->id }}
                            </div>
                            <span class="order-status {{ strtolower($order->status) }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                    @endforeach
                    <a href="{{ route('seller.sales.index') }}" style="color: #2563eb; text-decoration: none; font-size: 14px; font-weight: 600;">
                        Lihat Semua Pesanan →
                    </a>
                @else
                    <p style="color: #6b7280; font-size: 14px; margin: 0;">Belum ada pesanan</p>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
