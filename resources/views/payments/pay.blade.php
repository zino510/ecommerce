@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl font-bold mb-4">Pembayaran untuk {{ $order->getOrderNumber() }}</h1>

        <div class="bg-white rounded-lg shadow p-6">
            <p class="mb-4">Total yang harus dibayar: <strong>Rp{{ number_format($order->total_amount, 0, ',', '.') }}</strong></p>

            <form action="{{ route('payment.redirect', $order->id) }}" method="POST">
                @csrf
                <button class="bg-indigo-600 text-white px-4 py-2 rounded-lg">Lanjut ke Pembayaran (Simulasi)</button>
            </form>

            <p class="text-sm text-gray-600 mt-4">Ini adalah halaman simulasi pembayaran. Integrasikan gateway nyata (Midtrans, Xendit, Doku, dsb) sesuai kebutuhan.</p>
        </div>
    </div>
</div>
@endsection