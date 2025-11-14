@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Breadcrumb -->
        <nav class="mb-8 flex items-center space-x-2 text-sm">
            <a href="{{ route('home') }}" class="text-indigo-600 hover:text-indigo-700">Beranda</a>
            <span class="text-gray-500">/</span>
            <a href="{{ route('products.index') }}" class="text-indigo-600 hover:text-indigo-700">Produk</a>
            <span class="text-gray-500">/</span>
            <span class="text-gray-700">{{ $product->title }}</span>
        </nav>

        <div class="grid md:grid-cols-2 gap-8">
            <!-- Left: Product Images -->
            <div>
                <div class="bg-white rounded-lg shadow p-4 mb-4">
                    <img id="main-image" src="{{ $product->mainImage() }}" 
                         alt="{{ $product->title }}" 
                         class="w-full h-96 object-cover rounded-lg">
                </div>

                <!-- Thumbnail Gallery -->
                @if($product->images->count() > 1)
                    <div class="grid grid-cols-4 gap-2">
                        @foreach($product->images as $image)
                            <img src="{{ $image->getImageUrl() }}" 
                                 alt="{{ $image->alt_text }}" 
                                 class="w-full h-20 object-cover rounded cursor-pointer hover:opacity-70 transition thumbnail-img"
                                 data-full="{{ $image->getImageUrl() }}">
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Right: Product Details -->
            <div>
                <div class="bg-white rounded-lg shadow p-6">
                    <!-- Header -->
                    <div class="mb-6">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $product->title }}</h1>
                                <p class="text-gray-600">Kategori: <a href="{{ route('products.index', ['category' => $product->category_id]) }}" class="text-indigo-600 hover:underline">{{ $product->category->name ?? 'Tanpa Kategori' }}</a></p>
                            </div>
                            @auth
                                <button id="wishlist-btn" class="p-2 rounded-full {{ $inWishlist ? 'bg-red-100' : 'bg-gray-100' }} hover:bg-gray-200 transition" data-product-id="{{ $product->id }}">
                                    <svg class="w-6 h-6 {{ $inWishlist ? 'text-red-500' : 'text-gray-400' }}" fill="{{ $inWishlist ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                    </svg>
                                </button>
                            @endauth
                        </div>

                        <!-- Rating -->
                        <div class="flex items-center mb-4">
                            <div class="flex items-center">
                                @for($i = 0; $i < 5; $i++)
                                    <svg class="w-5 h-5 {{ $i < floor($product->averageRating()) ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                    </svg>
                                @endfor
                            </div>
                            <span class="text-gray-600 ml-3">({{ $product->totalReviews() }} ulasan)</span>
                        </div>
                    </div>

                    <!-- Badges -->
                    <div class="flex flex-wrap gap-2 mb-6">
                        @if($product->isNew())
                            <span class="inline-block bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold">Kondisi: Baru</span>
                        @else
                            <span class="inline-block bg-orange-100 text-orange-800 px-3 py-1 rounded-full text-sm font-semibold">Kondisi: Bekas</span>
                        @endif

                        @if($product->isInStock())
                            <span class="inline-block bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold">Stok Tersedia</span>
                        @else
                            <span class="inline-block bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-semibold">Stok Habis</span>
                        @endif
                    </div>

                    <!-- Price -->
                    <div class="border-t border-b border-gray-200 py-6 mb-6">
                        <p class="text-4xl font-bold text-indigo-600">
                            Rp{{ number_format($product->price, 0, ',', '.') }}
                        </p>
                        <p class="text-gray-600 mt-2">Stok: <span class="font-semibold">{{ $product->stock }} unit</span></p>
                    </div>

                    <!-- Description -->
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Deskripsi Produk</h3>
                        <p class="text-gray-700 leading-relaxed">{{ $product->description }}</p>
                    </div>

                    <!-- Product Details -->
                    <div class="grid grid-cols-2 gap-4 mb-6 p-4 bg-gray-50 rounded-lg">
                        <div>
                            <p class="text-gray-600 text-sm">Lokasi</p>
                            <p class="font-semibold text-gray-900">{{ $product->location ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Berat</p>
                            <p class="font-semibold text-gray-900">{{ $product->weight ? $product->weight . 'g' : '-' }}</p>
                        </div>
                    </div>

                    <!-- Seller Info -->
                    <div class="mb-6 p-4 bg-indigo-50 rounded-lg border border-indigo-200">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Informasi Penjual</h3>
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="font-semibold text-gray-900">{{ $product->user->name }}</p>
                                <p class="text-sm text-gray-600">{{ $product->user->totalProducts() }} produk</p>
                            </div>
                            <a href="{{ route('profile.show', $product->user->id) }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                                Kunjungi Toko
                            </a>
                        </div>
                    </div>

                    <!-- Add to Cart -->
                    @auth
                        <form method="POST" action="{{ route('cart.add', $product->id) }}" class="mb-4">
                            @csrf
                            <div class="flex items-center gap-4 mb-4">
                                <div class="flex items-center">
                                    <label class="mr-3 text-gray-700 font-medium">Jumlah:</label>
                                    <div class="flex items-center border border-gray-300 rounded-lg">
                                        <button type="button" onclick="decreaseQty()" class="px-3 py-2 text-gray-600 hover:bg-gray-100">−</button>
                                        <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $product->stock }}" class="w-12 text-center border-none focus:outline-none">
                                        <button type="button" onclick="increaseQty()" class="px-3 py-2 text-gray-600 hover:bg-gray-100">+</button>
                                    </div>
                                </div>
                            </div>

                            @if($product->isInStock())
                                <button type="submit" class="w-full bg-indigo-600 text-white py-3 rounded-lg hover:bg-indigo-700 transition font-semibold text-lg mb-3">
                                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                    Tambahkan ke Keranjang
                                </button>
                            @else
                                <button type="button" disabled class="w-full bg-gray-400 text-white py-3 rounded-lg cursor-not-allowed font-semibold text-lg">
                                    Stok Habis
                                </button>
                            @endif
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="block text-center w-full bg-indigo-600 text-white py-3 rounded-lg hover:bg-indigo-700 transition font-semibold text-lg mb-3">
                            Login untuk Membeli
                        </a>
                    @endauth
                </div>
            </div>
        </div>

        <!-- Reviews Section -->
        <div class="mt-12">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Ulasan Produk</h2>

                @auth
                    @if(auth()->user()->orders()->whereHas('items', function($q) { $q->where('product_id', $product->id); })->where('status', 'delivered')->exists())
                        <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                            <h3 class="font-semibold text-gray-900 mb-3">Berikan Ulasan Anda</h3>
                            <form action="{{ route('order.review', 0) }}" method="POST" class="hidden">
                                <!-- Review form will be implemented -->
                            </form>
                        </div>
                    @endif
                @endauth

                @if($reviews->count())
                    <div class="space-y-6">
                        @foreach($reviews as $review)
                            <div class="border-t border-gray-200 pt-6 first:border-t-0">
                                <div class="flex items-start justify-between mb-3">
                                    <div>
                                        <p class="font-semibold text-gray-900">{{ $review->user->name }}</p>
                                        <p class="text-sm text-gray-600">{{ $review->created_at->diffForHumans() }}</p>
                                    </div>
                                    <div class="flex">
                                        @for($i = 0; $i < 5; $i++)
                                            <svg class="w-4 h-4 {{ $i < $review->rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                            </svg>
                                        @endfor
                                    </div>
                                </div>
                                <p class="text-gray-700">{{ $review->comment }}</p>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination for reviews -->
                    <div class="mt-6">
                        {{ $reviews->links() }}
                    </div>
                @else
                    <p class="text-gray-600 text-center py-8">Belum ada ulasan untuk produk ini</p>
                @endif
            </div>
        </div>

        <!-- Related Products -->
        @if($related->count())
            <div class="mt-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Produk Terkait</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                    @foreach($related as $item)
                        <div class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden">
                            <img src="{{ $item->mainImage() }}" alt="{{ $item->title }}" class="w-full h-40 object-cover">
                            <div class="p-4">
                                <h3 class="font-semibold text-gray-900 line-clamp-2 mb-2">{{ $item->title }}</h3>
                                <p class="text-lg font-bold text-indigo-600 mb-3">
                                    Rp{{ number_format($item->price, 0, ',', '.') }}
                                </p>
                                <a href="{{ route('product.show', $item->slug) }}" class="block text-center bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700 transition">
                                    Lihat
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
// Image gallery
document.querySelectorAll('.thumbnail-img').forEach(img => {
    img.addEventListener('click', function() {
        document.getElementById('main-image').src = this.dataset.full;
    });
});

// Quantity buttons
function increaseQty() {
    const input = document.getElementById('quantity');
    const max = parseInt(input.max);
    if (parseInt(input.value) < max) {
        input.value = parseInt(input.value) + 1;
    }
}

function decreaseQty() {
    const input = document.getElementById('quantity');
    if (parseInt(input.value) > 1) {
        input.value = parseInt(input.value) - 1;
    }
}

// Wishlist toggle
document.getElementById('wishlist-btn')?.addEventListener('click', function() {
    const productId = this.dataset.productId;
    fetch(`/wishlist/toggle/${productId}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        }
    })
    .then(r => r.json())
    .then(data => {
        if(data.added) {
            this.classList.remove('bg-gray-100');
            this.classList.add('bg-red-100');
            this.querySelector('svg').classList.add('text-red-500');
            this.querySelector('svg').classList.remove('text-gray-400');
            this.querySelector('svg').setAttribute('fill', 'currentColor');
        } else {
            this.classList.add('bg-gray-100');
            this.classList.remove('bg-red-100');
            this.querySelector('svg').classList.remove('text-red-500');
            this.querySelector('svg').classList.add('text-gray-400');
            this.querySelector('svg').setAttribute('fill', 'none');
        }
    });
});
</script>
@endpush
@endsection