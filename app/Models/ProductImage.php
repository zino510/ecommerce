<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProductImage extends Model
{
    use HasFactory;
    protected $fillable = ['product_id', 'url', 'alt_text', 'is_primary', 'image_url'];

    protected $casts = [
        'is_primary' => 'boolean',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function getImageUrl()
    {
        return $this->image_url ?? $this->url ?? asset('images/placeholder.jpg');
    }

    public function setAsPrimary()
    {
        // Remove primary from others
        $this->product->images()->update(['is_primary' => false]);
        // Set this as primary
        $this->update(['is_primary' => true]);
    }
}