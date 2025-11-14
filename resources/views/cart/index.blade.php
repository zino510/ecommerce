@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12">
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900">🛒 Keranjang Belanja</h1>
        <p class="text-gray-600 mt-2">Periksa dan perbarui produk Anda sebelum checkout</p>
    </div>

    @if($cartItems && $cartItems->count() > 0)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Cart Items -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="border-b border-gray-200 p-6">
                        <h2 class="text-2xl font-bold text-gray-900">{{ $cartItems->count() }} Produk</h2>
                    </div>

                    <div class="divide-y divide-gray-200">
                        @foreach($cartItems as $item)
                            <div class="p-6 hover:bg-gray-50 transition">
                                <div class="flex gap-4">
                                    <!-- Product Image -->
                                    <div class="w-24 h-24 bg-gray-200 rounded-lg overflow-hidden flex-shrink-0">
                                        <img src="{{ $item->product?->mainImage?->getImageUrl() ?? 'https://via.placeholder.com/100' }}" 
                                             alt="{{ $item->product?->title }}" 
                                             class="w-full h-full object-cover">
                                    </div>

                                    <!-- Product Info -->
                                    <div class="flex-1">
                                        <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $item->product?->title }}</h3>
                                        <p class="text-sm text-gray-600 mb-3">Harga: Rp {{ number_format($item->unit_price ?? 0, 0, ',', '.') }}</p>
                                        
                                        <!-- Quantity Control -->
                                        <div class="flex items-center gap-3 mb-4">
                                            <button onclick="updateQuantity({{ $item->id }}, {{ ($item->qty ?? 1) - 1 }})" 
                                                    class="p-2 border-2 border-gray-300 rounded-lg hover:bg-gray-100 transition">
                                                <span class="text-lg">−</span>
                                            </button>
                                            <input type="number" value="{{ $item->qty ?? 1 }}" 
                                                   class="w-12 text-center border-2 border-gray-300 rounded-lg" disabled>
                                            <button onclick="updateQuantity({{ $item->id }}, {{ ($item->qty ?? 1) + 1 }})" 
                                                    class="p-2 border-2 border-gray-300 rounded-lg hover:bg-gray-100 transition">
                                                <span class="text-lg">+</span>
                                            </button>
                                        </div>

                                        <!-- Subtotal -->
                                        <p class="text-lg font-bold text-blue-600">
                                            Rp {{ number_format(($item->unit_price ?? 0) * ($item->qty ?? 1), 0, ',', '.') }}
                                        </p>
                                    </div>

                                    <!-- Remove Button -->
                                    <button onclick="removeItem({{ $item->id }})" 
                                            class="text-red-500 hover:text-red-700 hover:bg-red-50 p-3 rounded-lg transition">
                                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Clear Cart -->
                    <div class="border-t border-gray-200 p-6 bg-gray-50">
                        <form action="{{ route('cart.clear') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-red-600 hover:text-red-700 font-semibold">
                                Kosongkan Keranjang
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Order Summary Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-lg p-6 sticky top-24 space-y-4">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Ringkasan Pesanan</h3>

                    <div class="space-y-3">
                        <div class="flex justify-between text-gray-700">
                            <span>Subtotal:</span>
                            <span class="font-semibold">Rp {{ number_format($cart?->getSubtotal() ?? 0, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-gray-700">
                            <span>Ongkir:</span>
                            <span class="font-semibold">Rp {{ number_format($cart?->getShippingFee() ?? 0, 0, ',', '.') }}</span>
                        </div>
                        <div class="border-t-2 border-gray-200 pt-3">
                            <div class="flex justify-between">
                                <span class="text-lg font-bold text-gray-900">Total:</span>
                                <span class="text-2xl font-bold text-blue-600">Rp {{ number_format($cart?->getTotal() ?? 0, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    <button onclick="window.location.href='{{ route('checkout.index') }}'" 
                            class="w-full px-6 py-4 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white rounded-lg font-bold text-lg transition-all shadow-md hover:shadow-lg">
                        Lanjut ke Pembayaran
                    </button>

                    <a href="{{ route('home') }}" 
                       class="block w-full px-6 py-3 text-center text-blue-600 border-2 border-blue-600 hover:bg-blue-50 rounded-lg font-bold transition">
                        Lanjut Belanja
                    </a>
                </div>
            </div>
        </div>
    @else
        <!-- Empty Cart -->
        <div class="bg-white rounded-xl shadow-lg p-16 text-center max-w-md mx-auto">
            <div class="text-6xl mb-6">🛒</div>
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Keranjang Kosong</h2>
            <p class="text-gray-600 mb-8">Tidak ada produk di keranjang Anda. Yuk mulai belanja!</p>
            <a href="{{ route('home') }}" 
               class="inline-block px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-bold transition shadow-md hover:shadow-lg">
                Mulai Belanja
            </a>
        </div>
    @endif
</div>

<script>
function updateQuantity(itemId, newQty) {
    if (newQty < 1) {
        removeItem(itemId);
        return;
    }
    
    fetch(`/cart/update/${itemId}`, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ qty: newQty })
    }).then(r => r.json()).then(data => {
        if (data.success) {
            location.reload();
        }
    });
}

function removeItem(itemId) {
    if (confirm('Hapus produk dari keranjang?')) {
        fetch(`/cart/remove/${itemId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        }).then(r => r.json()).then(data => {
            if (data.success) {
                location.reload();
            }
        });
    }
}
</script>
@endsection
