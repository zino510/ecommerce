@extends('layouts.app')

@section('title', 'Edit Produk - E-Shop Seller')

@section('content')
<div style="padding: 24px 0; max-width: 800px;">
    <h1 style="font-size: 28px; font-weight: 700; margin-bottom: 32px;">Edit Produk</h1>

    <form action="{{ route('seller.products.update', $product) }}" method="POST" style="background: white; padding: 24px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
        @csrf
        @method('PATCH')

        <!-- Title -->
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #1f2937;">Judul Produk *</label>
            <input type="text" name="title" required style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px;" placeholder="Masukkan judul produk" value="{{ old('title', $product->title) }}">
            @error('title')<span style="color: #dc2626; font-size: 12px;">{{ $message }}</span>@enderror
        </div>

        <!-- Description -->
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #1f2937;">Deskripsi *</label>
            <textarea name="description" required style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; font-family: inherit; min-height: 120px;" placeholder="Jelaskan detail produk Anda">{{ old('description', $product->description) }}</textarea>
            @error('description')<span style="color: #dc2626; font-size: 12px;">{{ $message }}</span>@enderror
        </div>

        <!-- Category -->
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #1f2937;">Kategori *</label>
            <select name="category_id" required style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px;">
                <option value="">-- Pilih Kategori --</option>
                @foreach ($categories as $category)
                    <optgroup label="{{ $category->name }}">
                        @foreach ($category->children as $child)
                            <option value="{{ $child->id }}" {{ old('category_id', $product->category_id) == $child->id ? 'selected' : '' }}>
                                {{ $child->name }}
                            </option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>
            @error('category_id')<span style="color: #dc2626; font-size: 12px;">{{ $message }}</span>@enderror
        </div>

        <!-- Price -->
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #1f2937;">Harga (Rp) *</label>
            <input type="number" name="price" required style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px;" placeholder="0" value="{{ old('price', $product->price) }}">
            @error('price')<span style="color: #dc2626; font-size: 12px;">{{ $message }}</span>@enderror
        </div>

        <!-- Stock -->
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #1f2937;">Stok *</label>
            <input type="number" name="stock" required style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px;" placeholder="0" value="{{ old('stock', $product->stock) }}">
            @error('stock')<span style="color: #dc2626; font-size: 12px;">{{ $message }}</span>@enderror
        </div>

        <!-- Condition -->
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #1f2937;">Kondisi Barang *</label>
            <select name="condition" required style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px;">
                <option value="">-- Pilih Kondisi --</option>
                <option value="new" {{ old('condition', $product->condition) == 'new' ? 'selected' : '' }}>Baru</option>
                <option value="like-new" {{ old('condition', $product->condition) == 'like-new' ? 'selected' : '' }}>Seperti Baru</option>
                <option value="good" {{ old('condition', $product->condition) == 'good' ? 'selected' : '' }}>Bagus</option>
                <option value="fair" {{ old('condition', $product->condition) == 'fair' ? 'selected' : '' }}>Cukup Baik</option>
            </select>
            @error('condition')<span style="color: #dc2626; font-size: 12px;">{{ $message }}</span>@enderror
        </div>

        <!-- Status -->
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #1f2937;">Status *</label>
            <select name="status" required style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px;">
                <option value="draft" {{ old('status', $product->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="published" {{ old('status', $product->status) == 'published' ? 'selected' : '' }}>Dipublikasikan</option>
            </select>
            @error('status')<span style="color: #dc2626; font-size: 12px;">{{ $message }}</span>@enderror
        </div>

        <!-- Location -->
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #1f2937;">Lokasi</label>
            <input type="text" name="location" style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px;" placeholder="Kota/Provinsi" value="{{ old('location', $product->location) }}">
        </div>

        <!-- Weight -->
        <div style="margin-bottom: 24px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #1f2937;">Berat (kg)</label>
            <input type="number" name="weight" step="0.1" style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px;" placeholder="0" value="{{ old('weight', $product->weight) }}">
        </div>

        <!-- Buttons -->
        <div style="display: flex; gap: 12px;">
            <button type="submit" style="flex: 1; background: #2563eb; color: white; padding: 12px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600;">
                Simpan Perubahan
            </button>
            <a href="{{ route('seller.products.index') }}" style="flex: 1; background: #f3f4f6; color: #1f2937; padding: 12px; border-radius: 6px; text-decoration: none; text-align: center; font-weight: 600;">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
