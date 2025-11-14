@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12">
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900">💳 Checkout</h1>
        <p class="text-gray-600 mt-2">Lengkapi informasi untuk menyelesaikan pembelian</p>
    </div>

    <form action="{{ route('checkout.process') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        @csrf

        <!-- Checkout Form -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Alamat Pengiriman -->
            <div class="bg-white rounded-xl shadow-lg p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">📍 Alamat Pengiriman</h2>

                <div class="space-y-4">
                    @forelse(Auth::user()->addresses ?? [] as $address)
                        <label class="border-2 border-gray-200 rounded-lg p-4 cursor-pointer hover:border-blue-500 transition" 
                               for="address-{{ $address->id }}">
                            <div class="flex items-start gap-4">
                                <input type="radio" name="address_id" value="{{ $address->id }}" id="address-{{ $address->id }}"
                                       class="mt-1" {{ $loop->first ? 'checked' : '' }}>
                                <div class="flex-1">
                                    <h3 class="font-bold text-gray-900">{{ $address->recipient_name }}</h3>
                                    <p class="text-sm text-gray-600 mt-1">{{ $address->address_line }}</p>
                                    <p class="text-sm text-gray-600">{{ $address->city }}, {{ $address->province }}</p>
                                    <p class="text-sm text-gray-600">{{ $address->postal_code }}</p>
                                    <p class="text-sm font-semibold text-gray-700 mt-2">{{ $address->phone }}</p>
                                    @if($address->is_default)
                                        <span class="inline-block mt-2 px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-bold">
                                            Alamat Utama
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </label>
                    @empty
                        <p class="text-gray-600">Tidak ada alamat. Silakan tambahkan alamat pengiriman.</p>
                    @endforelse
                </div>

                <!-- Add New Address -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <button type="button" onclick="toggleNewAddress()" 
                            class="text-blue-600 hover:text-blue-700 font-bold flex items-center gap-2">
                        <span class="text-xl">+</span> Tambah Alamat Baru
                    </button>

                    <div id="new-address-form" class="hidden mt-4 p-4 bg-blue-50 rounded-lg space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <input type="text" name="new_address[recipient_name]" placeholder="Nama Penerima" 
                                   class="px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <input type="tel" name="new_address[phone]" placeholder="Nomor Telepon" 
                                   class="px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <textarea name="new_address[address_line]" placeholder="Alamat Lengkap" rows="3"
                                  class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                        <div class="grid grid-cols-2 gap-4">
                            <input type="text" name="new_address[city]" placeholder="Kota" 
                                   class="px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <input type="text" name="new_address[province]" placeholder="Provinsi" 
                                   class="px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <input type="text" name="new_address[postal_code]" placeholder="Kode Pos" 
                               class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </div>

            <!-- Metode Pembayaran -->
            <div class="bg-white rounded-xl shadow-lg p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">💰 Metode Pembayaran</h2>

                <div class="space-y-3">
                    <label class="border-2 border-blue-500 bg-blue-50 rounded-lg p-4 cursor-pointer">
                        <div class="flex items-center gap-4">
                            <input type="radio" name="payment_method" value="transfer" checked class="w-5 h-5">
                            <div>
                                <h3 class="font-bold text-gray-900">Transfer Bank</h3>
                                <p class="text-sm text-gray-600">Transfer langsung ke rekening kami</p>
                            </div>
                        </div>
                    </label>
                    
                    <label class="border-2 border-gray-200 rounded-lg p-4 cursor-pointer hover:border-blue-500 transition">
                        <div class="flex items-center gap-4">
                            <input type="radio" name="payment_method" value="ewallet" class="w-5 h-5">
                            <div>
                                <h3 class="font-bold text-gray-900">E-Wallet (OVO, GCash, Dana)</h3>
                                <p class="text-sm text-gray-600">Pembayaran via e-wallet</p>
                            </div>
                        </div>
                    </label>

                    <label class="border-2 border-gray-200 rounded-lg p-4 cursor-pointer hover:border-blue-500 transition">
                        <div class="flex items-center gap-4">
                            <input type="radio" name="payment_method" value="cod" class="w-5 h-5">
                            <div>
                                <h3 class="font-bold text-gray-900">Bayar di Tempat (COD)</h3>
                                <p class="text-sm text-gray-600">Pembayaran saat barang tiba</p>
                            </div>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Catatan -->
            <div class="bg-white rounded-xl shadow-lg p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">📝 Catatan Pesanan</h2>
                <textarea name="notes" rows="4" placeholder="Masukkan catatan atau permintaan khusus untuk penjual..." 
                          class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-lg p-8 sticky top-24 space-y-4">
                <h3 class="text-2xl font-bold text-gray-900 mb-6">📦 Ringkasan Pesanan</h3>

                <div class="space-y-4 pb-6 border-b-2 border-gray-200">
                    @foreach($cart->cartItems ?? [] as $item)
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <p class="font-semibold text-gray-900 line-clamp-1">{{ $item->product?->title }}</p>
                                <p class="text-sm text-gray-600">× {{ $item->qty ?? 1 }}</p>
                            </div>
                            <p class="font-bold text-gray-900 text-right">
                                Rp {{ number_format(($item->unit_price ?? 0) * ($item->qty ?? 1), 0, ',', '.') }}
                            </p>
                        </div>
                    @endforeach
                </div>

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

                <button type="submit" 
                        class="w-full px-6 py-4 bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white rounded-lg font-bold text-lg transition-all shadow-md hover:shadow-lg mt-6">
                    ✓ Pesan Sekarang
                </button>

                <a href="{{ route('cart.index') }}" 
                   class="block w-full px-6 py-3 text-center text-gray-600 border-2 border-gray-300 hover:bg-gray-50 rounded-lg font-bold transition">
                    Kembali ke Keranjang
                </a>
            </div>
        </div>
    </form>
</div>

<script>
function toggleNewAddress() {
    const form = document.getElementById('new-address-form');
    form.classList.toggle('hidden');
}
</script>
@endsection
