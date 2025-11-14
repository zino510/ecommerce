@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center gap-6">
                <img src="{{ $user->avatar_url ?? asset('images/avatar-placeholder.png') }}" class="w-20 h-20 rounded-full object-cover" alt="">
                <div>
                    <h1 class="text-2xl font-bold">{{ $user->name }}</h1>
                    <p class="text-sm text-gray-600">{{ $user->bio ?? '-' }}</p>
                    <div class="mt-2 text-sm text-gray-600">{{ $user->city ?? '' }} {{ $user->province ?? '' }}</div>
                </div>
                <div class="ml-auto">
                    <a href="{{ route('products.index', ['user' => $user->id]) }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg">Lihat Semua Produk</a>
                </div>
            </div>
        </div>

        <div class="mt-6">
            <h2 class="text-xl font-bold mb-4">Produk oleh {{ $user->name }}</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                @foreach($products as $product)
                    <div class="bg-white rounded-lg shadow p-4">
                        <img src="{{ $product->mainImage() }}" class="w-full h-40 object-cover rounded mb-3">
                        <h3 class="font-semibold">{{ $product->title }}</h3>
                        <p class="text-indigo-600 font-bold">Rp{{ number_format($product->price, 0, ',', '.') }}</p>
                        <a href="{{ route('product.show', $product->slug) }}" class="inline-block mt-3 text-indigo-600">Lihat</a>
                    </div>
                @endforeach
            </div>

            <div class="mt-6">{{ $products->links() }}</div>
        </div>
    </div>
</div>
@endsection