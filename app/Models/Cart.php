<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = ['user_id'];

    protected $casts = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(CartItem::class);
    }

    // 📊 Accessors
    public function getTotalItems()
    {
        return $this->items()->sum('qty');
    }

    public function getSubtotal()
    {
        return $this->items()->selectRaw('SUM(qty * unit_price) as total')
            ->value('total') ?? 0;
    }

    public function getShippingFee($baseFee = 25000)
    {
        return $this->getSubtotal() > 500000 ? 0 : $baseFee;
    }

    public function getTotal($baseFee = 25000)
    {
        return $this->getSubtotal() + $this->getShippingFee($baseFee);
    }

    public function isEmpty()
    {
        return $this->items()->count() === 0;
    }

    public function clear()
    {
        return $this->items()->delete();
    }
}