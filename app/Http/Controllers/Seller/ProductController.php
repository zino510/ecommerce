<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            // Hanya seller yang bisa akses
            if (!auth()->user()->isSeller()) {
                abort(403, 'Hanya seller yang dapat mengakses fitur ini.');
            }
            return $next($request);
        });
    }

    /**
     * Display list of seller's products
     */
    public function index(Request $request)
    {
        $query = auth()->user()->products();

        // Filter by search
        if ($request->has('search') && $request->search) {
            $query->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
        }

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Sort
        $query->latest();

        $products = $query->with(['category', 'images'])
            ->paginate(15);

        return view('seller.products.index', compact('products'));
    }

    /**
     * Show form to create new product
     */
    public function create()
    {
        $categories = Category::whereNull('parent_id')->with('children')->get();
        return view('seller.products.create', compact('categories'));
    }

    /**
     * Store new product
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'condition' => 'required|in:new,like-new,good,fair',
            'status' => 'required|in:draft,published',
            'location' => 'nullable|string',
            'weight' => 'nullable|numeric',
        ]);

        // Generate slug
        $validated['slug'] = Str::slug($validated['title']) . '-' . Str::random(6);
        $validated['user_id'] = auth()->id();

        Product::create($validated);

        return redirect()->route('seller.products.index')
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    /**
     * Show form to edit product
     */
    public function edit(Product $product)
    {
        // Check ownership
        if ($product->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke produk ini.');
        }

        $categories = Category::whereNull('parent_id')->with('children')->get();
        return view('seller.products.edit', compact('product', 'categories'));
    }

    /**
     * Update product
     */
    public function update(Request $request, Product $product)
    {
        // Check ownership
        if ($product->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke produk ini.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'condition' => 'required|in:new,like-new,good,fair',
            'status' => 'required|in:draft,published',
            'location' => 'nullable|string',
            'weight' => 'nullable|numeric',
        ]);

        $product->update($validated);

        return redirect()->route('seller.products.index')
            ->with('success', 'Produk berhasil diperbarui!');
    }

    /**
     * Delete product
     */
    public function destroy(Product $product)
    {
        // Check ownership
        if ($product->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke produk ini.');
        }

        $product->delete();

        return redirect()->route('seller.products.index')
            ->with('success', 'Produk berhasil dihapus!');
    }
}
