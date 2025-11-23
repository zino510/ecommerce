@extends('layouts.app')

@section('title', 'Penjualan - E-Shop Seller')

@section('content')
<div style="padding: 24px 0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px;">
        <h1 style="font-size: 28px; font-weight: 700; margin: 0;">📊 Penjualan</h1>
        <a href="{{ route('seller.dashboard') }}" style="color: #2563eb; text-decoration: none;">← Kembali ke Dashboard</a>
    </div>

    <!-- Stats -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 32px;">
        <div style="background: white; padding: 20px; border-radius: 8px; border: 1px solid #e5e7eb;">
            <div style="font-size: 12px; color: #6b7280; margin-bottom: 8px;">Total Penjualan</div>
            <div style="font-size: 24px; font-weight: 700; color: #1f2937;">{{ $totalOrders }}</div>
        </div>
        <div style="background: white; padding: 20px; border-radius: 8px; border: 1px solid #e5e7eb;">
            <div style="font-size: 12px; color: #6b7280; margin-bottom: 8px;">Total Revenue</div>
            <div style="font-size: 24px; font-weight: 700; color: #1f2937;">Rp {{ number_format($totalSales, 0, ',', '.') }}</div>
        </div>
        <div style="background: white; padding: 20px; border-radius: 8px; border: 1px solid #e5e7eb;">
            <div style="font-size: 12px; color: #6b7280; margin-bottom: 8px;">Pesanan Menunggu</div>
            <div style="font-size: 24px; font-weight: 700; color: #1f2937;">{{ $pendingOrders }}</div>
        </div>
    </div>

    <!-- Orders Table -->
    @if ($orderItems->count() > 0)
        <table style="width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <thead>
                <tr style="background: #f9fafb; border-bottom: 1px solid #e5e7eb;">
                    <th style="padding: 16px; text-align: left; font-weight: 600; color: #6b7280;">Order ID</th>
                    <th style="padding: 16px; text-align: left; font-weight: 600; color: #6b7280;">Produk</th>
                    <th style="padding: 16px; text-align: left; font-weight: 600; color: #6b7280;">Pembeli</th>
                    <th style="padding: 16px; text-align: left; font-weight: 600; color: #6b7280;">Harga</th>
                    <th style="padding: 16px; text-align: left; font-weight: 600; color: #6b7280;">Status</th>
                    <th style="padding: 16px; text-align: center; font-weight: 600; color: #6b7280;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orderItems as $item)
                    <tr style="border-bottom: 1px solid #e5e7eb;">
                        <td style="padding: 16px; font-weight: 600;">#{{ $item->order?->order_number }}</td>
                        <td style="padding: 16px;">{{ $item->product?->title }}</td>
                        <td style="padding: 16px;">{{ $item->order?->user?->name }}</td>
                        <td style="padding: 16px;">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td style="padding: 16px;">
                            <span style="display: inline-block; padding: 4px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; background: {{ match($item->order?->status) { 'pending' => '#fef3c7', 'processing' => '#dbeafe', 'shipped' => '#e0e7ff', 'delivered' => '#dcfce7', default => '#f3f4f6' } }}; color: {{ match($item->order?->status) { 'pending' => '#92400e', 'processing' => '#1e40af', 'shipped' => '#3730a3', 'delivered' => '#166534', default => '#6b7280' } }};">
                                {{ ucfirst($item->order?->status ?? 'unknown') }}
                            </span>
                        </td>
                        <td style="padding: 16px; text-align: center;">
                            <a href="{{ route('seller.sales.show', $item->order_id) }}" style="color: #2563eb; text-decoration: none; font-weight: 600;">Lihat</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Pagination -->
        <div style="margin-top: 24px;">
            {{ $orderItems->links() }}
        </div>
    @else
        <div style="background: white; padding: 48px; border-radius: 8px; text-align: center; color: #6b7280;">
            <p style="margin: 0; font-size: 16px;">Belum ada penjualan.</p>
        </div>
    @endif
</div>
@endsection
