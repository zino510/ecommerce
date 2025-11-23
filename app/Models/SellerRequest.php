<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SellerRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'store_name',
        'store_description',
        'phone_number',
        'address',
        'city',
        'province',
        'postal_code',
        'id_number',
        'id_type',
        'bank_account',
        'bank_name',
        'bank_account_name',
        'status',
        'rejection_reason',
        'verified_at',
        'verified_by',
    ];

    protected $casts = [
        'verified_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user that submitted this seller request
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the admin that verified this request
     */
    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * Check if request is pending
     */
    public function isPending()
    {
        return $this->status === 'pending';
    }

    /**
     * Check if request is approved
     */
    public function isApproved()
    {
        return $this->status === 'approved';
    }

    /**
     * Check if request is rejected
     */
    public function isRejected()
    {
        return $this->status === 'rejected';
    }

    /**
     * Approve the seller request
     */
    public function approve($verifiedBy)
    {
        $this->update([
            'status' => 'approved',
            'verified_at' => now(),
            'verified_by' => $verifiedBy,
        ]);

        // Update user role to seller and mark as verified
        $this->user->update([
            'role' => 'seller',
            'is_seller_verified' => true,
            'seller_verified_at' => now(),
        ]);

        return $this;
    }

    /**
     * Reject the seller request
     */
    public function reject($verifiedBy, $reason = null)
    {
        $this->update([
            'status' => 'rejected',
            'verified_at' => now(),
            'verified_by' => $verifiedBy,
            'rejection_reason' => $reason,
        ]);

        return $this;
    }
}
