@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Keranjang Belanja</h1>

        <div class="grid lg:grid-cols-3 gap-8">
            <!-- Cart Items -->
            <div class="lg:col-span-2">
                @if($cartItems->count())
                    <div class="bg-white rounded-lg shadow">
                        @foreach($cartItems as $item)
                            <div class="p-6 border-b border-gray-200 last:border-b-0 flex gap-6">
                                <!-- Product Image -->
                                <div class="flex-shrink-0 w-24 h-24">
                                    <img src="{{ $item->product->mainImage() }}" 
                                         alt="{{ $item->product->title }}" 
                                         class="w-full h-full object-cover rounded">
                                </div>

                                <!-- Product Details -->
                                <div class="flex-grow">
                                    <h3 class="text-lg font-semibold text-gray-900">
                                        <a href="{{ route('product.show', $item->product->slug) }}" class="hover:text-indigo-600">
                                            {{ $item->product->title }}
                                        </a>
                                    </h3>
                                    <p class="text-gray-600 text-sm mt-1">{{ $item->product->category->name ?? 'Tanpa Kategori' }}</p>
                                    <p class="text-indigo-600 font-bold mt-2">
                                        Rp{{ number_format($item->unit_price, 0, ',', '.') }}
                                    </p>
                                </div>

                                <!-- Quantity & Price -->
                                <div class="text-right">
                                    <div class="flex items-center justify-end border border-gray-300 rounded-lg inline-flex mb-3">
                                        <button type="button" onclick="updateQuantity({{ $item->id }}, {{ $item->qty - 1 }})" class="px-3 py-2 text-gray-600 hover:bg-gray-100">−</button>
                                        <span class="px-3 py-2 border-l border-r border-gray-300">{{ $item->qty }}</span>
                                        <button type="button" onclick="updateQuantity({{ $item->id }}, {{ $item->qty + 1 }})" class="px-3 py-2 text-gray-600 hover:bg-gray-100">+</button>
                                    </div>

                                    <p class="text-gray-700 mb-2">
                                        <span class="font-semibold">Rp{{ number_format($item->getSubtotal(), 0, ',', '.') }}</span>
                                    </p>

                                    <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-700 text-sm font-medium">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Continue Shopping -->
                    <div class="mt-6">
                        <a href="{{ route('products.index') }}" class="text-indigo-600 hover:text-indigo-700 font-medium">
                            ← Lanjutkan Belanja
                        </a>
                    </div>
                @else
                    <div class="bg-white rounded-lg shadow p-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Keranjang masih kosong</h3>
                        <p class="text-gray-600 mb-4">Mulai belanja produk berkualitas kami</p>
                        <a href="{{ route('products.index') }}" class="inline-block bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">
                            Jelajahi Produk
                        </a>
                    </div>
                @endif
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow p-6 sticky top-4">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Ringkasan Pesanan</h2>

                    <div class="space-y-4 mb-6 pb-6 border-b border-gray-200">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="font-semibold">Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Ongkos Kirim</span>
                            <span class="font-semibold">Rp{{ number_format($shippingFee, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="flex justify-between text-lg font-bold text-gray-900 mb-6">
                        <span>Total</span>
                        <span class="text-indigo-600">Rp{{ number_format($total, 0, ',', '.') }}</span>
                    </div>

                    @if($cartItems->count())
                        <a href="{{ route('checkout.index') }}" class="block w-full text-center bg-indigo-600 text-white py-3 rounded-lg hover:bg-indigo-700 transition font-semibold mb-3">
                            Lanjut ke Pembayaran
                        </a>
                        <form action="{{ route('cart.clear') }}" method="POST">
                            @csrf
                            <button type="submit" class="block w-full text-center bg-gray-200 text-gray-800 py-2 rounded-lg hover:bg-gray-300 transition font-medium" onclick="return confirm('Hapus semua produk dari keranjang?')">
                                Kosongkan Keranjang
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function updateQuantity(cartItemId, newQty) {
    if (newQty < 1) {
        if (confirm('Hapus produk ini dari keranjang?')) {
            window.location.href = `/cart/remove/${cartItemId}`;
        }
        return;
    }

    fetch(`/cart/update/${cartItemId}`, {
        method: 'PATCH',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ quantity: newQty })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.error || 'Terjadi kesalahan');
        }
    })
    .catch(err => {
        console.error(err);
        alert('Terjadi kesalahan');
    });
}
</script>
@endpush
@endsection