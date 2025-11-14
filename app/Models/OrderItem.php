<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = ['order_id', 'product_id', 'seller_id', 'qty', 'unit_price', 'item_total'];

    protected $casts = [
        'qty' => 'integer',
        'unit_price' => 'decimal:2',
        'item_total' => 'decimal:2',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }

    // 📊 Accessors
    public function hasReview()
    {
        return $this->review()->exists();
    }

    public function canBeReviewed()
    {
        return $this->order->isDelivered() && !$this->hasReview();
    }
}