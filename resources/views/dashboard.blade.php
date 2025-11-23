@extends('layouts.app')

@section('title', 'Dashboard - E-Shop')

@section('content')
<style>
    .dashboard-container {
        padding: 24px 0;
    }

    .dashboard-header {
        margin-bottom: 32px;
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
        margin-bottom: 16px;
    }

    .welcome-card-actions {
        display: flex;
        gap: 12px;
    }

    .welcome-card .btn {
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

    .welcome-card .btn-primary {
        background: white;
        color: #2563eb;
    }

    .welcome-card .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    .welcome-card .btn-secondary {
        background: rgba(255,255,255,0.2);
        color: white;
        border: 2px solid white;
    }

    .welcome-card .btn-secondary:hover {
        background: rgba(255,255,255,0.3);
    }

    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 32px;
    }

    .stat-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 24px;
        text-align: center;
        transition: all 0.3s;
    }

    .stat-card:hover {
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        transform: translateY(-4px);
    }

    .stat-icon {
        font-size: 32px;
        margin-bottom: 12px;
    }

    .stat-card.blue .stat-icon {
        color: #2563eb;
    }

    .stat-card.green .stat-icon {
        color: #10b981;
    }

    .stat-card.orange .stat-icon {
        color: #f97316;
    }

    .stat-card.red .stat-icon {
        color: #ef4444;
    }

    .stat-value {
        font-size: 28px;
        font-weight: 700;
        color: #111827;
        margin-bottom: 4px;
    }

    .stat-label {
        font-size: 14px;
        color: #6b7280;
    }

    /* Content Grid */
    .dashboard-content {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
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
        color: #111827;
        margin: 0;
    }

    .section-header a {
        font-size: 13px;
        color: #2563eb;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s;
    }

    .section-header a:hover {
        color: #1e40af;
    }

    /* Order Item */
    .order-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 0;
        border-bottom: 1px solid #f3f4f6;
        transition: background 0.3s;
        padding: 12px;
        margin: 0 -12px;
        border-radius: 6px;
    }

    .order-item:last-child {
        border-bottom: none;
    }

    .order-item:hover {
        background: #f9fafb;
    }

    .order-info {
        flex: 1;
    }

    .order-id {
        font-weight: 600;
        color: #111827;
        margin-bottom: 4px;
    }

    .order-date {
        font-size: 13px;
        color: #6b7280;
    }

    .order-status {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .order-status.pending {
        background: #fef3c7;
        color: #92400e;
    }

    .order-status.processing {
        background: #dbeafe;
        color: #1e40af;
    }

    .order-status.completed {
        background: #dcfce7;
        color: #15803d;
    }

    /* Recent Activity */
    .activity-item {
        display: flex;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid #f3f4f6;
    }

    .activity-item:last-child {
        border-bottom: none;
    }

    .activity-icon {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }

    .activity-icon.purchase {
        background: #dbeafe;
        color: #2563eb;
    }

    .activity-icon.message {
        background: #fef3c7;
        color: #f97316;
    }

    .activity-content {
        flex: 1;
    }

    .activity-title {
        font-weight: 600;
        color: #111827;
        margin-bottom: 2px;
        font-size: 14px;
    }

    .activity-time {
        font-size: 12px;
        color: #6b7280;
    }

    /* Empty State */
    .empty-message {
        text-align: center;
        padding: 24px;
        color: #6b7280;
    }

    .empty-message i {
        font-size: 32px;
        color: #d1d5db;
        margin-bottom: 12px;
        display: block;
    }

    /* Quick Actions */
    .quick-actions {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
        gap: 12px;
        margin-bottom: 24px;
    }

    .action-btn {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        padding: 16px 12px;
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        text-decoration: none;
        color: #374151;
        transition: all 0.3s;
        cursor: pointer;
        font-size: 13px;
    }

    .action-btn:hover {
        background: white;
        border-color: #2563eb;
        color: #2563eb;
    }

    .action-btn i {
        font-size: 24px;
    }

    @media (max-width: 768px) {
        .dashboard-content {
            grid-template-columns: 1fr;
        }

        .welcome-card {
            padding: 24px;
        }

        .welcome-card h1 {
            font-size: 24px;
        }

        .welcome-card-actions {
            flex-direction: column;
        }

        .welcome-card .btn {
            width: 100%;
            text-align: center;
        }
    }
</style>

<div class="container dashboard-container">
    <!-- Welcome Card -->
    <div class="welcome-card">
        <h1>👋 Selamat datang, {{ Auth::user()->name ?? 'User' }}!</h1>
        <p>Kelola pesanan, profil, dan preferensi belanja Anda di sini</p>
        <div class="welcome-card-actions">
            <a href="{{ route('products.index') }}" class="btn btn-primary">Mulai Belanja</a>
            <a href="{{ route('order.index') }}" class="btn btn-secondary">Lihat Pesanan</a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card blue">
            <div class="stat-icon"><i class="fas fa-shopping-bag"></i></div>
            <div class="stat-value">{{ Auth::user()->orders->count() ?? 0 }}</div>
            <div class="stat-label">Total Pesanan</div>
        </div>
        <div class="stat-card green">
            <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
            <div class="stat-value">{{ Auth::user()->orders->where('status', 'completed')->count() ?? 0 }}</div>
            <div class="stat-label">Pesanan Selesai</div>
        </div>
        <div class="stat-card orange">
            <div class="stat-icon"><i class="fas fa-spinner"></i></div>
            <div class="stat-value">{{ Auth::user()->orders->where('status', 'processing')->count() ?? 0 }}</div>
            <div class="stat-label">Dalam Proses</div>
        </div>
        <div class="stat-card red">
            <div class="stat-icon"><i class="fas fa-heart"></i></div>
            <div class="stat-value">{{ Auth::user()->wishlist?->items()->count() ?? 0 }}</div>
            <div class="stat-label">Wishlist</div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="dashboard-content">
        <!-- Recent Orders -->
        <div class="dashboard-section">
            <div class="section-header">
                <h2>📦 Pesanan Terbaru</h2>
                <a href="{{ route('order.index') }}">Lihat Semua</a>
            </div>
            @if (Auth::user()->orders()->count() > 0)
                @foreach (Auth::user()->orders()->latest()->take(5)->get() as $order)
                    <div class="order-item">
                        <div class="order-info">
                            <div class="order-id">Pesanan #{{ $order->id }}</div>
                            <div class="order-date">{{ $order->created_at->format('d M Y') }}</div>
                        </div>
                        <span class="order-status {{ strtolower($order->status ?? 'pending') }}">
                            {{ ucfirst($order->status ?? 'Pending') }}
                        </span>
                    </div>
                @endforeach
            @else
                <div class="empty-message">
                    <i class="fas fa-inbox"></i>
                    Belum ada pesanan
                </div>
            @endif
        </div>

        <!-- Recent Activity -->
        <div class="dashboard-section">
            <div class="section-header">
                <h2>🔔 Aktivitas Terbaru</h2>
            </div>
            <div class="activity-item">
                <div class="activity-icon purchase"><i class="fas fa-shopping-bag"></i></div>
                <div class="activity-content">
                    <div class="activity-title">Pesanan diterima</div>
                    <div class="activity-time">Hari ini</div>
                </div>
            </div>
            <div class="activity-item">
                <div class="activity-icon message"><i class="fas fa-envelope"></i></div>
                <div class="activity-content">
                    <div class="activity-title">Verifikasi email</div>
                    <div class="activity-time">2 hari lalu</div>
                </div>
            </div>
            <div class="activity-item">
                <div class="activity-icon purchase"><i class="fas fa-box"></i></div>
                <div class="activity-content">
                    <div class="activity-title">Pesanan dikirim</div>
                    <div class="activity-time">3 hari lalu</div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="dashboard-section">
            <div class="section-header">
                <h2>⚡ Akses Cepat</h2>
            </div>
            <div class="quick-actions">
                <a href="{{ route('products.index') }}" class="action-btn">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Belanja</span>
                </a>
                <a href="{{ route('order.index') }}" class="action-btn">
                    <i class="fas fa-box"></i>
                    <span>Pesanan</span>
                </a>
                <a href="{{ route('profile.edit') }}" class="action-btn">
                    <i class="fas fa-user"></i>
                    <span>Profil</span>
                </a>
                <a href="{{ route('cart.index') }}" class="action-btn">
                    <i class="fas fa-briefcase"></i>
                    <span>Keranjang</span>
                </a>
            </div>
        </div>
    </div>
</div>

@endsection
