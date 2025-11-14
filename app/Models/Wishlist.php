<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Wishlist extends Model
{
    use HasFactory;

    protected $fillable = ['user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(WishlistItem::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'wishlist_items', 'wishlist_id', 'product_id');
    }

    // 📊 Accessors
    public function getTotalItems()
    {
        return $this->items()->count();
    }

    public function isEmpty()
    {
        return $this->getTotalItems() === 0;
    }

    public function addProduct($productId)
    {
        if (!$this->items()->where('product_id', $productId)->exists()) {
            return $this->items()->create(['product_id' => $productId]);
        }
    }

    public function removeProduct($productId)
    {
        return $this->items()->where('product_id', $productId)->delete();
    }

    public function hasProduct($productId)
    {
        return $this->items()->where('product_id', $productId)->exists();
    }
}
