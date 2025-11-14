<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $fillable = [
        'user_id', 'label', 'receiver_name', 'phone',
        'address_line', 'city', 'province', 'postal_code'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}