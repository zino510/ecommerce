@extends('layouts.app')

@section('title', 'Beranda - E-Shop')

@section('content')
<!-- Hero Carousel Section -->
<section class="relative bg-gradient-to-r from-blue-600 to-indigo-800 text-white overflow-hidden">
    <div class="carousel relative h-96 md:h-full max-h-96 md:max-h-screen">
        <!-- Carousel Item 1 -->
        <div class="carousel-item active h-96 md:h-96 bg-gradient-to-r from-blue-600 via-blue-700 to-indigo-800 flex items-center">
            <div class="container mx-auto px-4 flex items-center justify-between">
                <div class="w-full md:w-1/2">
                    <h1 class="text-5xl md:text-6xl font-bold mb-6">Belanja Barang Bekas Berkualitas</h1>
                    <p class="text-xl md:text-2xl text-blue-100 mb-8">Temukan ribuan produk pilihan dengan harga terbaik dari penjual terpercaya di Indonesia</p>
                    <div class="flex gap-4">
                        <a href="{{ route('products.index') }}" class="bg-orange-500 hover:bg-orange-600 text-white px-8 py-4 rounded-lg font-bold text-lg transition-colors">
                            Mulai Belanja
                        </a>
                        <a href="#categories" class="border-2 border-white hover:bg-white hover:text-blue-600 text-white px-8 py-4 rounded-lg font-bold text-lg transition-colors">
                            Jelajahi Kategori
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Carousel Item 2 -->
        <div class="carousel-item h-96 md:h-96 bg-gradient-to-r from-purple-600 via-purple-700 to-pink-700 flex items-center hidden">
            <div class="container mx-auto px-4 flex items-center justify-between">
                <div class="w-full md:w-1/2">
                    <h1 class="text-5xl md:text-6xl font-bold mb-6">Dapatkan Diskon Hingga 70%</h1>
                    <p class="text-xl md:text-2xl text-purple-100 mb-8">Flash sale setiap hari dengan produk pilihan. Jangan lewatkan kesempatan emas!</p>
                    <a href="{{ route('products.index') }}" class="inline-block bg-yellow-400 hover:bg-yellow-500 text-gray-900 px-8 py-4 rounded-lg font-bold text-lg transition-colors">
                        Lihat Flash Sale
                    </a>
                </div>
            </div>
        </div>

        <!-- Carousel Controls -->
        <button onclick="changeCarousel(-1)" class="carousel-prev absolute left-4 top-1/2 transform -translate-y-1/2 z-10 bg-white bg-opacity-50 hover:bg-opacity-75 text-gray-900 px-4 py-2 rounded-lg transition">
            <i class="fas fa-chevron-left"></i>
        </button>
        <button onclick="changeCarousel(1)" class="carousel-next absolute right-4 top-1/2 transform -translate-y-1/2 z-10 bg-white bg-opacity-50 hover:bg-opacity-75 text-gray-900 px-4 py-2 rounded-lg transition">
            <i class="fas fa-chevron-right"></i>
        </button>

        <!-- Carousel Indicators -->
        <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex gap-2 z-10">
            <button onclick="goToCarousel(0)" class="carousel-indicator w-3 h-3 bg-white rounded-full opacity-100 transition"></button>
            <button onclick="goToCarousel(1)" class="carousel-indicator w-3 h-3 bg-white rounded-full opacity-50 transition"></button>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="bg-white py-12 border-b border-gray-200">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="text-center">
                <div class="mb-4">
                    <i class="fas fa-truck text-4xl text-blue-600"></i>
                </div>
                <h3 class="font-bold text-lg text-gray-900 mb-2">Pengiriman Cepat</h3>
                <p class="text-gray-600">Gratis ongkir untuk pembelian minimal dan pengiriman ke seluruh Indonesia</p>
            </div>
            <div class="text-center">
                <div class="mb-4">
                    <i class="fas fa-shield-alt text-4xl text-green-600"></i>
                </div>
                <h3 class="font-bold text-lg text-gray-900 mb-2">Pembayaran Aman</h3>
                <p class="text-gray-600">Berbagai metode pembayaran aman dan terpercaya dengan enkripsi SSL</p>
            </div>
            <div class="text-center">
                <div class="mb-4">
                    <i class="fas fa-undo text-4xl text-purple-600"></i>
                </div>
                <h3 class="font-bold text-lg text-gray-900 mb-2">Garansi Uang Kembali</h3>
                <p class="text-gray-600">Tidak puas? Kembalikan dalam 7 hari untuk pengembalian dana 100%</p>
            </div>
            <div class="text-center">
                <div class="mb-4">
                    <i class="fas fa-headset text-4xl text-orange-600"></i>
                </div>
                <h3 class="font-bold text-lg text-gray-900 mb-2">Dukungan 24/7</h3>
                <p class="text-gray-600">Tim customer service siap membantu Anda kapan saja melalui berbagai channel</p>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section id="categories" class="py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-bold text-gray-900 mb-12 text-center">Kategori Produk</h2>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @php
                $categories = [
                    ['name' => 'Elektronik', 'icon' => '📱', 'color' => 'blue'],
                    ['name' => 'Fashion', 'icon' => '👕', 'color' => 'pink'],
                    ['name' => 'Furniture', 'icon' => '🛋️', 'color' => 'amber'],
                    ['name' => 'Peralatan Rumah', 'icon' => '🏠', 'color' => 'green'],
                    ['name' => 'Olahraga', 'icon' => '⚽', 'color' => 'red'],
                    ['name' => 'Buku & Media', 'icon' => '📚', 'color' => 'indigo'],
                    ['name' => 'Mainan', 'icon' => '🎮', 'color' => 'purple'],
                    ['name' => 'Lainnya', 'icon' => '📦', 'color' => 'gray'],
                ];
            @endphp

            @foreach($categories as $cat)
                <a href="{{ route('products.index') }}" class="group">
                    <div class="bg-white rounded-lg shadow-md p-8 text-center hover:shadow-lg hover:scale-105 transition-all duration-300">
                        <div class="text-6xl mb-4">{{ $cat['icon'] }}</div>
                        <h3 class="font-bold text-lg text-gray-900 group-hover:text-blue-600 transition">{{ $cat['name'] }}</h3>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<section class="py-12 bg-white">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-bold text-gray-900 mb-12 text-center">Produk Unggulan</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @php
                $featured = [
                    ['name' => 'Laptop Gaming ASUS ROG', 'price' => 8500000, 'rating' => 4.8, 'reviews' => 245],
                    ['name' => 'iPhone 12 Pro Max', 'price' => 12000000, 'rating' => 4.9, 'reviews' => 512],
                    ['name' => 'Kursi Gaming Premium', 'price' => 2500000, 'rating' => 4.7, 'reviews' => 89],
                    ['name' => 'Sofa Kulit Minimalis', 'price' => 5800000, 'rating' => 4.6, 'reviews' => 156],
                ];
            @endphp

            @foreach($featured as $product)
                <a href="{{ route('products.index') }}" class="group">
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-all duration-300">
                        <!-- Product Image -->
                        <div class="relative h-48 bg-gradient-to-br from-gray-300 to-gray-400 flex items-center justify-center group-hover:scale-105 transition-transform duration-300 overflow-hidden">
                            <i class="fas fa-box text-6xl text-gray-500"></i>
                        </div>

                        <!-- Product Info -->
                        <div class="p-4">
                            <h3 class="font-bold text-lg text-gray-900 mb-2 line-clamp-2 group-hover:text-blue-600">{{ $product['name'] }}</h3>
                            
                            <!-- Rating -->
                            <div class="flex items-center mb-3">
                                <div class="flex">
                                    @for($i = 0; $i < 5; $i++)
                                        <i class="fas fa-star text-sm {{ $i < floor($product['rating']) ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                                    @endfor
                                </div>
                                <span class="text-sm text-gray-600 ml-2">({{ $product['reviews'] }})</span>
                            </div>

                            <!-- Price -->
                            <p class="text-2xl font-bold text-blue-600 mb-4">Rp{{ number_format($product['price'], 0, ',', '.') }}</p>

                            <!-- Add to Cart Button -->
                            <button onclick="event.preventDefault(); alert('Lihat detail produk untuk menambahkan ke keranjang')" 
                                    class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg font-semibold transition-colors">
                                <i class="fas fa-shopping-cart mr-2"></i>Tambah Keranjang
                            </button>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('products.index') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-bold text-lg transition-colors">
                Lihat Semua Produk
            </a>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-bold text-gray-900 mb-12 text-center">Apa Kata Pelanggan Kami</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white rounded-lg shadow-md p-8">
                <div class="flex mb-4">
                    @for($i = 0; $i < 5; $i++)
                        <i class="fas fa-star text-yellow-400"></i>
                    @endfor
                </div>
                <p class="text-gray-700 mb-4">"Sangat puas dengan produk yang saya beli. Kualitas bagus, pengiriman cepat, dan seller sangat responsif. Akan belanja lagi!"</p>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center text-white font-bold">AR</div>
                    <div class="ml-4">
                        <p class="font-bold text-gray-900">Ahmad Rizki</p>
                        <p class="text-sm text-gray-600">Jakarta, Indonesia</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-8">
                <div class="flex mb-4">
                    @for($i = 0; $i < 5; $i++)
                        <i class="fas fa-star text-yellow-400"></i>
                    @endfor
                </div>
                <p class="text-gray-700 mb-4">"Platform yang user-friendly dan aman. Banyak pilihan produk dan harga yang kompetitif. Rekomendasi untuk temen-temen saya!"</p>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-gradient-to-br from-pink-400 to-pink-600 rounded-full flex items-center justify-center text-white font-bold">SN</div>
                    <div class="ml-4">
                        <p class="font-bold text-gray-900">Siti Nurhaliza</p>
                        <p class="text-sm text-gray-600">Surabaya, Indonesia</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-8">
                <div class="flex mb-4">
                    @for($i = 0; $i < 5; $i++)
                        <i class="fas fa-star text-yellow-400"></i>
                    @endfor
                </div>
                <p class="text-gray-700 mb-4">"Customer service yang luar biasa baik. Bantuan cepat saat ada masalah. Belanja di sini sangat menyenangkan dan aman!"</p>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-gradient-to-br from-green-400 to-green-600 rounded-full flex items-center justify-center text-white font-bold">BD</div>
                    <div class="ml-4">
                        <p class="font-bold text-gray-900">Budi Santoso</p>
                        <p class="text-sm text-gray-600">Bandung, Indonesia</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-gradient-to-r from-blue-600 to-indigo-800 text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-4xl font-bold mb-6">Siap Berbelanja?</h2>
        <p class="text-xl text-blue-100 mb-8">Bergabunglah dengan jutaan pembeli puas di E-Shop</p>
        <div class="flex flex-col md:flex-row gap-4 justify-center">
            @auth
                <a href="{{ route('products.index') }}" class="inline-block bg-orange-500 hover:bg-orange-600 text-white px-8 py-4 rounded-lg font-bold text-lg transition-colors">
                    Mulai Berbelanja
                </a>
            @else
                <a href="{{ route('login') }}" class="inline-block bg-white hover:bg-gray-100 text-blue-600 px-8 py-4 rounded-lg font-bold text-lg transition-colors">
                    Masuk
                </a>
                <a href="{{ route('register') }}" class="inline-block bg-orange-500 hover:bg-orange-600 text-white px-8 py-4 rounded-lg font-bold text-lg transition-colors">
                    Daftar Gratis
                </a>
            @endauth
        </div>
    </div>
</section>

<script>
let currentSlide = 0;
const slides = document.querySelectorAll('.carousel-item');
const indicators = document.querySelectorAll('.carousel-indicator');

function changeCarousel(direction) {
    currentSlide += direction;
    if (currentSlide >= slides.length) currentSlide = 0;
    if (currentSlide < 0) currentSlide = slides.length - 1;
    updateCarousel();
}

function goToCarousel(index) {
    currentSlide = index;
    updateCarousel();
}

function updateCarousel() {
    slides.forEach((slide, index) => {
        slide.classList.toggle('active', index === currentSlide);
    });
    indicators.forEach((indicator, index) => {
        indicator.style.opacity = index === currentSlide ? '1' : '0.5';
    });
}

// Auto slide every 5 seconds
setInterval(() => changeCarousel(1), 5000);
</script>
@endsection
