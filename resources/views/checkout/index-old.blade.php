@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-semibold mb-6">Checkout</h1>

@if($cartItems->count())
    <div class="grid md:grid-cols-2 gap-6">
        <div>
            <h2 class="text-lg font-semibold mb-3">Ringkasan Pesanan</h2>
            <ul class="divide-y">
                @foreach($cartItems as $item)
                    <li class="py-2 flex justify-between">
                        <span>{{ $item->product->title }} (x{{ $item->quantity }})</span>
                        <span>Rp{{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</span>
                    </li>
                @endforeach
            </ul>
            <p class="mt-4 font-bold">
                Total: Rp{{ number_format($cartItems->sum(fn($i) => $i->product->price * $i->quantity), 0, ',', '.') }}
            </p>
        </div>

        <div>
            <h2 class="text-lg font-semibold mb-3">Alamat & Pembayaran</h2>
            <form method="POST" action="{{ route('checkout.process') }}" class="space-y-4">
                @csrf
                <input type="text" name="address" placeholder="Alamat lengkap" required class="w-full border p-3 rounded-lg">
                <input type="text" name="city" placeholder="Kota" required class="w-full border p-3 rounded-lg">
                <input type="text" name="postal_code" placeholder="Kode Pos" required class="w-full border p-3 rounded-lg">
                <button class="bg-green-600 text-white px-5 py-3 rounded-lg hover:bg-green-700 w-full">
                    Proses Pesanan
                </button>
            </form>
        </div>
    </div>
@else
    <p>Tidak ada item untuk checkout.</p>
@endif
@endsection