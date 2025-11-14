@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-8">
    <div class="bg-white p-8 rounded shadow">
        <h1 class="text-2xl font-bold mb-4">Invoice {{ $order->getOrderNumber() }}</h1>
        <div class="flex justify-between mb-6">
            <div>
                <div class="font-semibold">{{ $order->user->name }}</div>
                <div class="text-sm text-gray-600">{{ $order->user->email }}</div>
            </div>
            <div class="text-right">
                <div class="text-sm text-gray-600">Tanggal: {{ $order->created_at->format('d M Y') }}</div>
                <div class="text-sm text-gray-600">Status: {{ ucfirst($order->status) }}</div>
            </div>
        </div>

        <table class="w-full mb-6">
            <thead>
                <tr class="text-left text-sm text-gray-600 border-b">
                    <th class="py-2">Produk</th>
                    <th class="py-2">Qty</th>
                    <th class="py-2 text-right">Harga</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr class="border-b">
                        <td class="py-2">{{ $item->product->title }}</td>
                        <td class="py-2">{{ $item->qty }}</td>
                        <td class="py-2 text-right">Rp{{ number_format($item->item_total, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="flex justify-end">
            <div class="w-1/3">
                <div class="flex justify-between text-gray-600">
                    <span>Subtotal</span>
                    <span>Rp{{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Ongkir</span>
                    <span>Rp{{ number_format($order->shipping_fee, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between font-bold text-lg mt-3">
                    <span>Total</span>
                    <span>Rp{{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <div class="mt-6 text-sm text-gray-600">Terima kasih telah berbelanja.</div>
    </div>
</div>
@endsection