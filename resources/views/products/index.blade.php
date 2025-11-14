@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-blue-600 via-blue-700 to-indigo-800 text-white py-16">
    <div class="container mx-auto px-4">
        <div class="max-w-3xl">
            <h1 class="text-5xl font-bold mb-4">Jelajahi Produk Berkualitas</h1>
            <p class="text-xl text-blue-100 mb-8">Temukan barang bekas berkualitas dengan harga terbaik dari penjual terpercaya</p>
            
            <!-- Hero Search -->
            <form action="{{ route('search') }}" method="GET" class="flex gap-2">
                <input type="text" name="search" placeholder="Cari produk..." 
                       class="flex-1 px-6 py-4 rounded-lg text-gray-900 focus:outline-none focus:ring-4 focus:ring-blue-300 text-lg"
                       value="{{ request('search') }}">
                <button type="submit" class="px-8 py-4 bg-orange-500 hover:bg-orange-600 rounded-lg font-bold transition-colors text-lg">
                    Cari
                </button>
            </form>
        </div>
    </div>
</section>

<!-- Category Quick Links -->
<section class="bg-white py-6 border-b border-gray-200 sticky top-0 z-40 shadow-sm">
    <div class="container mx-auto px-4">
        <div class="flex overflow-x-auto gap-3 pb-2">
            <a href="{{ route('home') }}" class="px-6 py-2 bg-blue-600 text-white rounded-full font-semibold whitespace-nowrap hover:bg-blue-700 transition">Semua</a>
            @foreach($categories ?? [] as $category)
                <a href="{{ route('home', ['category' => $category->id]) }}" 
                   class="px-6 py-2 bg-gray-100 text-gray-700 rounded-full border-2 border-gray-200 hover:border-blue-500 whitespace-nowrap transition-colors font-medium">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Main Content -->
<div class="container mx-auto px-4 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Sidebar Filters -->
        <aside class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-lg p-6 space-y-6 sticky top-24">
                <div>
                    <h3 class="text-lg font-bold text-gray-900 mb-1">Filter</h3>
                    <p class="text-sm text-gray-500 mb-4">Cari produk yang Anda inginkan</p>
                </div>
                
                <form action="{{ route('home') }}" method="GET" class="space-y-6">
                    <!-- Search -->
                    <div>
                        <label class="block text-sm font-bold text-gray-900 mb-3">Cari Produk</label>
                        <input type="text" name="search" placeholder="Ketik kata kunci..." 
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                               value="{{ request('search') }}">
                    </div>

                    <!-- Category -->
                    <div>
                        <label class="block text-sm font-bold text-gray-900 mb-3">Kategori</label>
                        <select name="category" class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                            <option value="">Semua Kategori</option>
                            @foreach($categories ?? [] as $category)
                                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Condition -->
                    <div>
                        <label class="block text-sm font-bold text-gray-900 mb-3">Kondisi Barang</label>
                        <div class="space-y-2">
                            @foreach(['new' => 'Baru', 'like-new' => 'Seperti Baru', 'good' => 'Bagus', 'fair' => 'Cukup Baik'] as $value => $label)
                                <label class="flex items-center cursor-pointer group">
                                    <input type="radio" name="condition" value="{{ $value }}" {{ request('condition') == $value ? 'checked' : '' }}
                                           class="w-4 h-4 text-blue-600">
                                    <span class="ml-3 text-gray-700 group-hover:text-gray-900 font-medium">{{ $label }}</span>
                                </label>
                            @endforeach
                            <label class="flex items-center cursor-pointer group">
                                <input type="radio" name="condition" value="" {{ !request('condition') ? 'checked' : '' }}
                                       class="w-4 h-4 text-blue-600">
                                <span class="ml-3 text-gray-700 group-hover:text-gray-900 font-medium">Semua</span>
                            </label>
                        </div>
                    </div>

                    <!-- Price Range -->
                    <div>
                        <label class="block text-sm font-bold text-gray-900 mb-3">Rentang Harga (Rp)</label>
                        <div class="space-y-3">
                            <input type="number" name="min_price" placeholder="Harga Minimum" 
                                   class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                                   value="{{ request('min_price') }}">
                            <input type="number" name="max_price" placeholder="Harga Maksimum" 
                                   class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                                   value="{{ request('max_price') }}">
                        </div>
                    </div>

                    <!-- Sort -->
                    <div>
                        <label class="block text-sm font-bold text-gray-900 mb-3">Urutkan</label>
                        <select name="sort_by" class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                            <option value="newest" {{ request('sort_by') == 'newest' ? 'selected' : '' }}>Terbaru</option>
                            <option value="price-low" {{ request('sort_by') == 'price-low' ? 'selected' : '' }}>Harga Terendah</option>
                            <option value="price-high" {{ request('sort_by') == 'price-high' ? 'selected' : '' }}>Harga Tertinggi</option>
                            <option value="popular" {{ request('sort_by') == 'popular' ? 'selected' : '' }}>Paling Populer</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full px-4 py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white rounded-lg font-bold transition-all shadow-md hover:shadow-lg">
                        Terapkan Filter
                    </button>
                    <a href="{{ route('home') }}" class="block w-full px-4 py-3 text-center text-gray-600 hover:text-gray-900 font-bold border-2 border-gray-300 rounded-lg hover:bg-gray-50 transition">
                        Reset Filter
                    </a>
                </form>
            </div>
        </aside>

        <!-- Products Grid -->
        <main class="lg:col-span-3">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900">Produk Tersedia</h2>
                    <p class="text-gray-600 mt-1">{{ $products->total() ?? 0 }} produk ditemukan</p>
                </div>
            </div>

            @if($products->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($products as $product)
                        <div class="bg-white rounded-xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden group">
                            <!-- Product Image -->
                            <div class="relative bg-gray-200 h-56 overflow-hidden">
                                <img src="{{ $product->mainImage?->getImageUrl() ?? 'https://via.placeholder.com/300x200?text=No+Image' }}" 
                                     alt="{{ $product->title }}" 
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                                
                                <!-- Condition Badge -->
                                <div class="absolute top-4 right-4">
                                    @if($product->isNew ?? false)
                                        <span class="bg-green-500 text-white px-4 py-2 rounded-full text-xs font-bold shadow-lg">BARU</span>
                                    @else
                                        <span class="bg-orange-500 text-white px-4 py-2 rounded-full text-xs font-bold shadow-lg">{{ ucfirst($product->condition ?? 'Used') }}</span>
                                    @endif
                                </div>

                                <!-- Stock Badge -->
                                @if(($product->stock ?? 0) == 0)
                                    <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center">
                                        <span class="text-white text-lg font-bold bg-red-500 px-6 py-2 rounded-lg">HABIS</span>
                                    </div>
                                @endif

                                <!-- Wishlist Button -->
                                <button onclick="toggleWishlist({{ $product->id }})" 
                                        class="absolute top-4 left-4 p-3 bg-white rounded-full hover:bg-red-500 hover:text-white transition-all shadow-md hover:shadow-lg transform hover:scale-110"
                                        id="wishlist-{{ $product->id }}">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"></path>
                                    </svg>
                                </button>
                            </div>

                            <!-- Product Info -->
                            <div class="p-5">
                                <h3 class="text-sm font-bold text-gray-900 line-clamp-2 mb-3 group-hover:text-blue-600 transition">{{ $product->title }}</h3>
                                
                                <!-- Seller Info -->
                                <div class="flex items-center gap-2 mb-4 pb-4 border-b border-gray-200 text-xs text-gray-600">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v-1h8v1z"></path></svg>
                                    <span class="font-medium">{{ $product->user->name ?? 'Penjual' }}</span>
                                </div>

                                <!-- Rating -->
                                <div class="flex items-center justify-between mb-4">
                                    <div class="flex text-yellow-400 gap-0.5">
                                        @for($i = 0; $i < 5; $i++)
                                            @if($i < floor($product->averageRating ?? 0))
                                                <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                            @else
                                                <svg class="w-4 h-4 fill-gray-300" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                            @endif
                                        @endfor
                                    </div>
                                    <span class="text-xs text-gray-600 font-medium">({{ $product->totalReviews ?? 0 }} review)</span>
                                </div>

                                <!-- Price -->
                                <div class="mb-5">
                                    <p class="text-2xl font-bold text-blue-600">Rp {{ number_format($product->price ?? 0, 0, ',', '.') }}</p>
                                    <p class="text-xs text-gray-500 mt-2">Stok: <span class="font-bold text-gray-700">{{ $product->stock ?? 0 }} barang</span></p>
                                </div>

                                <!-- Action Buttons -->
                                <div class="space-y-2">
                                    <a href="{{ route('product.show', $product->slug) }}" 
                                       class="block w-full px-4 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-center font-bold transition-colors shadow-md hover:shadow-lg">
                                        Lihat Detail
                                    </a>
                                    @if(($product->stock ?? 0) > 0)
                                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="w-full">
                                            @csrf
                                            <button type="submit" class="w-full px-4 py-3 bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white rounded-lg font-bold transition-all shadow-md hover:shadow-lg">
                                                🛒 Keranjang
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-12">
                    {{ $products->links() }}
                </div>
            @else
                <div class="bg-white rounded-xl shadow-lg p-16 text-center">
                    <svg class="w-20 h-20 mx-auto text-gray-300 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                    </svg>
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">Produk Tidak Ditemukan</h3>
                    <p class="text-gray-600 mb-8 text-lg">Coba ubah filter atau lakukan pencarian dengan kata kunci lain</p>
                    <a href="{{ route('home') }}" class="inline-block px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-bold shadow-md hover:shadow-lg transition">
                        Kembali ke Katalog
                    </a>
                </div>
            @endif
        </main>
    </div>
</div>

<script>
function toggleWishlist(productId) {
    const btn = document.getElementById('wishlist-' + productId);
    const isAdded = btn.classList.contains('text-red-500');
    
    if (isAdded) {
        btn.classList.remove('text-red-500', 'bg-red-50');
        btn.classList.add('text-gray-700');
    } else {
        btn.classList.add('text-red-500', 'bg-red-50');
    }
}
</script>
@endsection
