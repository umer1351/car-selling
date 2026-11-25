<?php

namespace App\Models;

use App\Enums\ListingPaymentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ListingPayment extends Model
{
    /** @use HasFactory<\Database\Factories\ListingPaymentFactory> */
    use HasFactory;

    protected $fillable = [
        'transaction_reference',
        'proof_path',
    ];

    protected function casts(): array
    {
        return [
            'status' => ListingPaymentStatus::class,
            'amount' => 'integer',
            'verified_at' => 'datetime',
            'rejected_at' => 'datetime',
        ];
    }

    public function listing(): BelongsTo
    {
        return $this->belongsTo(CarListing::class, 'car_listing_id');
    }

    public function payer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(AdvertisementPackage::class, 'advertisement_package_id');
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function rejectedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    public function isPending(): bool
    {
        return $this->status === ListingPaymentStatus::Pending;
    }
}