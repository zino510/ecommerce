@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl font-bold mb-4">Detail Pesanan {{ $order->getOrderNumber() }}</h1>

        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <div class="flex justify-between mb-4">
                <div>
                    <div class="text-sm text-gray-500">Dipesan pada {{ $order->created_at->format('d M Y H:i') }}</div>
                    <div class="font-semibold">Status: {{ ucfirst($order->status) }}</div>
                </div>
                <div class="text-right">
                    <div class="font-bold text-lg">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</div>
                    <a href="{{ route('order.invoice', $order->id) }}" class="text-sm text-indigo-600">Unduh Invoice</a>
                </div>
            </div>

            <div class="border-t pt-4">
                <h3 class="font-semibold mb-2">Alamat Pengiriman</h3>
                <div class="text-sm text-gray-700">{{ $order->address->receiver_name }} • {{ $order->address->address_line }}, {{ $order->address->city }}, {{ $order->address->province }} {{ $order->address->postal_code }}</div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Item Pesanan</h3>
            <div class="space-y-4">
                @foreach($order->items as $item)
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <img src="{{ $item->product->mainImage() }}" class="w-16 h-16 object-cover rounded" alt="">
                            <div>
                                <div class="font-semibold">{{ $item->product->title }}</div>
                                <div class="text-sm text-gray-600">x{{ $item->qty }}</div>
                            </div>
                        </div>
                        <div class="font-semibold">Rp{{ number_format($item->item_total, 0, ',', '.') }}</div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 border-t pt-4">
                <div class="flex justify-between text-gray-600">
                    <span>Subtotal</span>
                    <span>Rp{{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Ongkos Kirim</span>
                    <span>Rp{{ number_format($order->shipping_fee, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-lg font-bold mt-3">
                    <span>Total</span>
                    <span class="text-indigo-600">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="mt-6 flex gap-3">
                @if($order->canBeCancelled())
                    <form method="POST" action="{{ route('order.cancel', $order->id) }}">
                        @csrf
                        <button class="bg-red-600 text-white px-4 py-2 rounded-lg">Batalkan Pesanan</button>
                    </form>
                @endif

                @if($order->status === 'shipped')
                    <form method="POST" action="{{ route('order.mark-received', $order->id) }}">
                        @csrf
                        <button class="bg-green-600 text-white px-4 py-2 rounded-lg">Konfirmasi Diterima</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection