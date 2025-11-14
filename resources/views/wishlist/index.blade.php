@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Wishlist Anda</h1>

        @if($items->count())
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                @foreach($items as $item)
                    <div class="bg-white rounded-lg shadow p-4">
                        <img src="{{ $item->product->mainImage() }}" class="w-full h-40 object-cover rounded mb-3">
                        <h3 class="font-semibold">{{ $item->product->title }}</h3>
                        <p class="text-indigo-600 font-bold mt-2">Rp{{ number_format($item->product->price, 0, ',', '.') }}</p>
                        <div class="mt-4 flex gap-2">
                            <form action="{{ route('wishlist.remove', $item->product->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600">Hapus</button>
                            </form>
                            <a href="{{ route('product.show', $item->product->slug) }}" class="ml-auto text-indigo-600">Lihat</a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-lg shadow p-12 text-center">
                <h3 class="text-lg font-medium">Wishlist Anda kosong</h3>
                <p class="text-gray-600 mt-2">Tambahkan produk ke wishlist untuk menyimpannya nanti.</p>
            </div>
        @endif
    </div>
</div>
@endsection