<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $fillable = ['cart_id', 'product_id', 'qty', 'unit_price'];

    protected $casts = [
        'qty' => 'integer',
        'unit_price' => 'decimal:2',
    ];

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // 📊 Accessors
    public function getSubtotal()
    {
        return $this->qty * $this->unit_price;
    }

    public function incrementQuantity($amount = 1)
    {
        $this->increment('qty', $amount);
    }

    public function decrementQuantity($amount = 1)
    {
        if ($this->qty > 1) {
            $this->decrement('qty', $amount);
        }
    }
}