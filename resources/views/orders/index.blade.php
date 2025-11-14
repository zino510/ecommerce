@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Daftar Pesanan</h1>

        @if($orders->count())
            <div class="space-y-4">
                @foreach($orders as $order)
                    <div class="bg-white rounded-lg shadow p-6 flex justify-between items-center">
                        <div>
                            <div class="text-sm text-gray-500">{{ $order->getOrderNumber() }} • {{ $order->created_at->format('d M Y') }}</div>
                            <div class="font-semibold text-gray-900">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</div>
                            <div class="text-sm text-gray-600">Status: <span class="font-medium">{{ ucfirst($order->status) }}</span></div>
                        </div>
                        <div>
                            <a href="{{ route('order.show', $order->id) }}" class="inline-block bg-indigo-600 text-white px-4 py-2 rounded-lg">Detail</a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6">{{ $orders->links() }}</div>
        @else
            <div class="bg-white rounded-lg shadow p-12 text-center">
                <h3 class="text-lg font-medium">Anda belum memiliki pesanan</h3>
                <p class="text-gray-600 mt-2">Jelajahi produk kami dan buat pesanan pertama Anda.</p>
                <a href="{{ route('products.index') }}" class="inline-block mt-4 bg-indigo-600 text-white px-4 py-2 rounded-lg">Belanja Sekarang</a>
            </div>
        @endif
    </div>
</div>
@endsection