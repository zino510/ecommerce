<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = [
        'user_id', 'category_id', 'title', 'slug', 'description', 'condition',
        'price', 'currency', 'stock', 'location', 'weight', 'status', 'views_count'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'views_count' => 'integer',
    ];

    // 🔗 Relasi
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function wishlistItems()
    {
        return $this->hasMany(WishlistItem::class);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    // 📊 Scopes
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeActive($query)
    {
        return $query->where('status', '!=', 'hidden');
    }

    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    public function scopeByCondition($query, $condition)
    {
        return $query->where('condition', $condition);
    }

    public function scopePriceRange($query, $min, $max)
    {
        return $query->whereBetween('price', [$min, $max]);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
    }

    // 📊 Accessors & Mutators
    public function isNew(): bool
    {
        return $this->condition === 'new';
    }

    public function isUsed(): bool
    {
        return $this->condition === 'used';
    }

    public function isInStock(): bool
    {
        return $this->stock > 0;
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    public function mainImage()
    {
        return $this->images()->first()?->image_url ?? asset('images/placeholder.jpg');
    }

    public function averageRating()
    {
        return $this->reviews()->avg('rating') ?? 0;
    }

    public function totalReviews()
    {
        return $this->reviews()->count();
    }

    public function incrementViews()
    {
        $this->increment('views_count');
    }
}
