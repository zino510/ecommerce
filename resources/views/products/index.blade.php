@extends('layouts.app')

@section('title', 'Produk - E-Shop')

@section('content')
<style>
    .products-page {
        padding: 24px 0;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 32px;
        gap: 24px;
    }

    .page-header h1 {
        font-size: 32px;
        font-weight: 700;
        color: var(--gray-900);
        margin: 0;
    }

    .page-header .search-bar {
        flex: 1;
        max-width: 400px;
    }

    .search-bar input {
        width: 100%;
        padding: 12px 16px;
        border: 1px solid var(--gray-300);
        border-radius: 8px;
        font-size: 14px;
        transition: border-color 0.3s, box-shadow 0.3s;
    }

    .search-bar input:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .products-container {
        display: grid;
        grid-template-columns: 250px 1fr;
        gap: 24px;
    }

    /* Sidebar Filter */
    .filter-sidebar {
        background: white;
        border: 1px solid var(--gray-200);
        border-radius: 8px;
        padding: 20px;
        height: fit-content;
        position: sticky;
        top: 80px;
    }

    .filter-sidebar h3 {
        font-size: 16px;
        font-weight: 600;
        color: var(--gray-900);
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 2px solid var(--gray-100);
    }

    .filter-group {
        margin-bottom: 24px;
    }

    .filter-group:last-child {
        margin-bottom: 0;
    }

    .filter-group label {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 0;
        cursor: pointer;
        font-size: 14px;
        color: var(--gray-700);
        transition: color 0.3s;
    }

    .filter-group label:hover {
        color: var(--primary);
    }

    .filter-group input[type="checkbox"],
    .filter-group input[type="radio"] {
        cursor: pointer;
        accent-color: var(--primary);
    }

    .filter-group select {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid var(--gray-300);
        border-radius: 6px;
        font-size: 14px;
        color: var(--gray-700);
    }

    /* Products Grid */
    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 16px;
    }

    .product-card {
        background: white;
        border: 1px solid var(--gray-200);
        border-radius: 8px;
        overflow: hidden;
        transition: all 0.3s;
        cursor: pointer;
    }

    .product-card:hover {
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        transform: translateY(-2px);
        border-color: var(--primary);
    }

    .product-image {
        width: 100%;
        height: 180px;
        background: var(--gray-100);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        position: relative;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s;
    }

    .product-card:hover .product-image img {
        transform: scale(1.05);
    }

    .product-badge {
        position: absolute;
        top: 8px;
        right: 8px;
        background: var(--danger);
        color: white;
        padding: 4px 12px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
    }

    .product-info {
        padding: 12px;
    }

    .product-name {
        font-size: 14px;
        font-weight: 600;
        color: var(--gray-900);
        margin-bottom: 8px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .product-category {
        font-size: 12px;
        color: var(--gray-600);
        margin-bottom: 8px;
    }

    .product-condition {
        display: inline-block;
        font-size: 11px;
        background: var(--gray-100);
        color: var(--gray-700);
        padding: 4px 8px;
        border-radius: 4px;
        margin-bottom: 8px;
    }

    .product-price {
        font-size: 18px;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 12px;
    }

    .product-rating {
        display: flex;
        align-items: center;
        gap: 4px;
        margin-bottom: 12px;
        font-size: 12px;
    }

    .product-rating .stars {
        color: #fbbf24;
    }

    .product-rating .count {
        color: var(--gray-600);
    }

    .product-action {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }

    .btn-small {
        padding: 8px 12px;
        border: none;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
    }

    .btn-primary {
        background: var(--primary);
        color: white;
    }

    .btn-primary:hover {
        background: var(--primary-dark);
    }

    .btn-outline {
        background: white;
        border: 1px solid var(--gray-300);
        color: var(--gray-700);
    }

    .btn-outline:hover {
        border-color: var(--primary);
        color: var(--primary);
    }

    /* Empty State */
    .empty-state {
        grid-column: 1 / -1;
        text-align: center;
        padding: 60px 20px;
    }

    .empty-state i {
        font-size: 64px;
        color: var(--gray-300);
        margin-bottom: 16px;
    }

    .empty-state h3 {
        font-size: 20px;
        color: var(--gray-700);
        margin-bottom: 8px;
    }

    .empty-state p {
        color: var(--gray-600);
        margin-bottom: 16px;
    }

    /* Pagination */
    .pagination {
        display: flex;
        justify-content: center;
        gap: 8px;
        margin-top: 32px;
    }

    .pagination a,
    .pagination span {
        padding: 8px 12px;
        border: 1px solid var(--gray-300);
        border-radius: 6px;
        text-decoration: none;
        color: var(--gray-700);
        transition: all 0.3s;
    }

    .pagination a:hover {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
    }

    .pagination .active span {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
    }
</style>

<div class="container products-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1>Produk</h1>
        <div class="search-bar">
            <input type="text" placeholder="Cari produk...">
        </div>
    </div>

    <!-- Products Layout -->
    <div class="products-container">
        <!-- Sidebar Filter -->
        <aside class="filter-sidebar">
            <h3>Filter</h3>
            
            <!-- Category Filter -->
            <div class="filter-group">
                <h4 style="font-size: 13px; color: var(--gray-700); margin-bottom: 8px;">Kategori</h4>
                <select>
                    <option>Semua Kategori</option>
                    <option>Elektronik</option>
                    <option>Fashion</option>
                    <option>Furniture</option>
                    <option>Buku</option>
                </select>
            </div>

            <!-- Condition Filter -->
            <div class="filter-group">
                <h4 style="font-size: 13px; color: var(--gray-700); margin-bottom: 8px;">Kondisi Barang</h4>
                <label>
                    <input type="radio" name="condition" value="all" checked>
                    <span>Semua Kondisi</span>
                </label>
                <label>
                    <input type="radio" name="condition" value="new">
                    <span>Baru</span>
                </label>
                <label>
                    <input type="radio" name="condition" value="like-new">
                    <span>Seperti Baru</span>
                </label>
                <label>
                    <input type="radio" name="condition" value="good">
                    <span>Bagus</span>
                </label>
                <label>
                    <input type="radio" name="condition" value="fair">
                    <span>Cukup Baik</span>
                </label>
            </div>

            <!-- Price Range -->
            <div class="filter-group">
                <h4 style="font-size: 13px; color: var(--gray-700); margin-bottom: 8px;">Harga</h4>
                <label>
                    <input type="radio" name="price" value="all" checked>
                    <span>Semua Harga</span>
                </label>
                <label>
                    <input type="radio" name="price" value="0-100k">
                    <span>0 - 100rb</span>
                </label>
                <label>
                    <input type="radio" name="price" value="100k-500k">
                    <span>100rb - 500rb</span>
                </label>
                <label>
                    <input type="radio" name="price" value="500k-1m">
                    <span>500rb - 1jt</span>
                </label>
                <label>
                    <input type="radio" name="price" value="1m+">
                    <span>1jt+</span>
                </label>
            </div>

            <!-- Rating -->
            <div class="filter-group">
                <h4 style="font-size: 13px; color: var(--gray-700); margin-bottom: 8px;">Rating</h4>
                <label>
                    <input type="checkbox">
                    <span>⭐⭐⭐⭐⭐ 5 bintang</span>
                </label>
                <label>
                    <input type="checkbox">
                    <span>⭐⭐⭐⭐ 4+ bintang</span>
                </label>
                <label>
                    <input type="checkbox">
                    <span>⭐⭐⭐ 3+ bintang</span>
                </label>
            </div>
        </aside>

        <!-- Products Grid -->
        <main>
            @if ($products->count() > 0)
                <div class="products-grid">
                    @foreach ($products as $product)
                        <div class="product-card" onclick="window.location.href='{{ route('product.show', $product->slug) }}'">
                            <div class="product-image">
                                @if ($product->images->first())
                                    <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="{{ $product->name }}">
                                @else
                                    <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: var(--gray-100);">
                                        <i class="fas fa-image" style="font-size: 48px; color: var(--gray-300);"></i>
                                    </div>
                                @endif
                                @if ($product->discount_percentage)
                                    <span class="product-badge">-{{ $product->discount_percentage }}%</span>
                                @endif
                            </div>
                            <div class="product-info">
                                <div class="product-name">{{ $product->name }}</div>
                                <div class="product-category">{{ $product->category->name ?? 'N/A' }}</div>
                                <div class="product-condition">{{ ucfirst($product->condition) }}</div>
                                <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                                <div class="product-rating">
                                    <span class="stars">★★★★★</span>
                                    <span class="count">(0 ulasan)</span>
                                </div>
                                <div class="product-action">
                                    <button class="btn-small btn-primary" onclick="addToCart({{ $product->id }}, event)">
                                        <i class="fas fa-shopping-cart"></i> Beli
                                    </button>
                                    <button class="btn-small btn-outline" onclick="addToWishlist({{ $product->id }}, event)">
                                        <i class="fas fa-heart"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                @if ($products->hasPages())
                    <div class="pagination">
                        {{ $products->links() }}
                    </div>
                @endif
            @else
                <div class="empty-state">
                    <i class="fas fa-box-open"></i>
                    <h3>Tidak ada produk</h3>
                    <p>Tidak ada produk yang sesuai dengan filter Anda</p>
                </div>
            @endif
        </main>
    </div>
</div>

<script>
    function addToCart(productId, event) {
        event.stopPropagation();
        // Add to cart logic
        console.log('Added to cart:', productId);
    }

    function addToWishlist(productId, event) {
        event.stopPropagation();
        // Add to wishlist logic
        console.log('Added to wishlist:', productId);
    }
</script>
@endsection
