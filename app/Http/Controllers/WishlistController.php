<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use App\Models\Product;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display user's wishlist
     */
    public function index()
    {
        $wishlist = auth()->user()->wishlist ?? Wishlist::create(['user_id' => auth()->id()]);
        $items = $wishlist->items()->with('product.images')->paginate(12);

        return view('wishlist.index', compact('wishlist', 'items'));
    }

    /**
     * Add product to wishlist
     */
    public function add($productId)
    {
        $product = Product::findOrFail($productId);

        $wishlist = auth()->user()->wishlist ?? Wishlist::create(['user_id' => auth()->id()]);

        if (!$wishlist->hasProduct($productId)) {
            $wishlist->addProduct($productId);
            return redirect()->back()->with('success', 'Produk ditambahkan ke wishlist!');
        }

        return redirect()->back()->with('info', 'Produk sudah ada di wishlist!');
    }

    /**
     * Remove product from wishlist
     */
    public function remove($productId)
    {
        $wishlist = auth()->user()->wishlist;

        if ($wishlist) {
            $wishlist->removeProduct($productId);
            return redirect()->back()->with('success', 'Produk dihapus dari wishlist!');
        }

        return redirect()->back();
    }

    /**
     * Toggle wishlist status (JSON)
     */
    public function toggle($productId)
    {
        $wishlist = auth()->user()->wishlist ?? Wishlist::create(['user_id' => auth()->id()]);

        if ($wishlist->hasProduct($productId)) {
            $wishlist->removeProduct($productId);
            return response()->json(['success' => true, 'added' => false]);
        } else {
            $wishlist->addProduct($productId);
            return response()->json(['success' => true, 'added' => true]);
        }
    }

    /**
     * Check if product is in wishlist (JSON)
     */
    public function isInWishlist($productId)
    {
        $wishlist = auth()->user()->wishlist;
        $inWishlist = $wishlist ? $wishlist->hasProduct($productId) : false;

        return response()->json(['in_wishlist' => $inWishlist]);
    }

    /**
     * Get wishlist count
     */
    public function getCount()
    {
        $count = auth()->user()->wishlist?->getTotalItems() ?? 0;
        return response()->json(['count' => $count]);
    }
}
