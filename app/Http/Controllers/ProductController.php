<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Review;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display homepage with featured products
     */
    public function index(Request $request)
    {
        $query = Product::query();

        // Search functionality
        if ($request->has('search') && $request->search) {
            $query->search($request->search);
        }

        // Filter by category
        if ($request->has('category') && $request->category) {
            $query->byCategory($request->category);
        }

        // Filter by condition
        if ($request->has('condition') && $request->condition) {
            $query->byCondition($request->condition);
        }

        // Filter by price range
        if ($request->has('min_price') || $request->has('max_price')) {
            $minPrice = $request->min_price ?? 0;
            $maxPrice = $request->max_price ?? 999999999;
            $query->priceRange($minPrice, $maxPrice);
        }

        // Sort by
        $sortBy = $request->sort_by ?? 'newest';
        match($sortBy) {
            'newest' => $query->latest(),
            'oldest' => $query->oldest(),
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderByDesc('price'),
            'most_viewed' => $query->orderByDesc('views_count'),
            default => $query->latest()
        };

        $products = $query->with(['category', 'images', 'reviews'])
            ->published()
            ->paginate(12);

        $categories = Category::whereNull('parent_id')->with('children')->get();

        return view('products.index', compact('products', 'categories'));
    }

    /**
     * Show a single product detail
     */
    public function show($slug)
    {
        $product = Product::with(['category', 'images', 'user', 'reviews.user'])
            ->where('slug', $slug)
            ->published()
            ->firstOrFail();

        // Increment views
        $product->incrementViews();

        // Get related products
        $related = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->published()
            ->limit(4)
            ->get();

        // Get reviews
        $reviews = $product->reviews()->with('user')->latest()->paginate(10);

        // Check if user has this product in wishlist
        $inWishlist = auth()->check() ? 
            auth()->user()->wishlist?->hasProduct($product->id) : false;

        return view('products.show', compact('product', 'related', 'reviews', 'inWishlist'));
    }

    /**
     * Get products by category (JSON API)
     */
    public function getByCategory($categoryId)
    {
        $products = Product::where('category_id', $categoryId)
            ->published()
            ->with(['images', 'category'])
            ->limit(12)
            ->get();

        return response()->json($products);
    }

    /**
     * Search products (JSON API)
     */
    public function search(Request $request)
    {
        $products = Product::search($request->q ?? '')
            ->published()
            ->with(['images', 'category'])
            ->limit(20)
            ->get();

        return response()->json($products);
    }

    /**
     * Get product ratings and reviews
     */
    public function getReviews($productId)
    {
        $product = Product::findOrFail($productId);
        $reviews = $product->reviews()->with('user')->latest()->paginate(15);

        return response()->json([
            'avg_rating' => $product->averageRating(),
            'total_reviews' => $product->totalReviews(),
            'reviews' => $reviews
        ]);
    }
}