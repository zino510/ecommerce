@extends('layouts.app')

@section('title', 'Kelola Produk - E-Shop Seller')

@section('content')
<div style="padding: 24px 0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px;">
        <h1 style="font-size: 28px; font-weight: 700; margin: 0;">📦 Kelola Produk</h1>
        <a href="{{ route('seller.products.create') }}" style="background: #2563eb; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: 600;">
            + Tambah Produk
        </a>
    </div>

    @if ($products->count() > 0)
        <table style="width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <thead>
                <tr style="background: #f9fafb; border-bottom: 1px solid #e5e7eb;">
                    <th style="padding: 16px; text-align: left; font-weight: 600; color: #6b7280;">Produk</th>
                    <th style="padding: 16px; text-align: left; font-weight: 600; color: #6b7280;">Harga</th>
                    <th style="padding: 16px; text-align: left; font-weight: 600; color: #6b7280;">Stok</th>
                    <th style="padding: 16px; text-align: left; font-weight: 600; color: #6b7280;">Status</th>
                    <th style="padding: 16px; text-align: center; font-weight: 600; color: #6b7280;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                    <tr style="border-bottom: 1px solid #e5e7eb;">
                        <td style="padding: 16px;">
                            <div style="font-weight: 600; color: #1f2937;">{{ $product->title }}</div>
                            <div style="font-size: 12px; color: #6b7280; margin-top: 4px;">{{ $product->category?->name }}</div>
                        </td>
                        <td style="padding: 16px;">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td style="padding: 16px;">{{ $product->stock }} unit</td>
                        <td style="padding: 16px;">
                            <span style="display: inline-block; padding: 4px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; background: {{ $product->status === 'published' ? '#dcfce7' : '#f3f4f6' }}; color: {{ $product->status === 'published' ? '#166534' : '#6b7280' }};">
                                {{ $product->status === 'published' ? '✓ Dipublikasikan' : 'Draft' }}
                            </span>
                        </td>
                        <td style="padding: 16px; text-align: center;">
                            <a href="{{ route('seller.products.edit', $product) }}" style="color: #2563eb; text-decoration: none; font-weight: 600; margin-right: 12px;">Edit</a>
                            <form action="{{ route('seller.products.destroy', $product) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="color: #dc2626; background: none; border: none; cursor: pointer; font-weight: 600;">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Pagination -->
        <div style="margin-top: 24px;">
            {{ $products->links() }}
        </div>
    @else
        <div style="background: white; padding: 48px; border-radius: 8px; text-align: center; color: #6b7280;">
            <p style="margin: 0; font-size: 16px;">Belum ada produk.</p>
            <a href="{{ route('seller.products.create') }}" style="color: #2563eb; text-decoration: none; font-weight: 600;">Buat produk pertama Anda →</a>
        </div>
    @endif
</div>
@endsection
