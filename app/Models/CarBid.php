<?php

namespace App\Models;

use App\Enums\CarBidStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CarBid extends Model
{
    /** @use HasFactory<\Database\Factories\CarBidFactory> */
    use HasFactory;

    protected $fillable = [
        'amount',
        'message',
    ];

    protected function casts(): array
    {
        return [
            'status' => CarBidStatus::class,
            'amount' => 'integer',
        ];
    }

    public function listing(): BelongsTo
    {
        return $this->belongsTo(CarListing::class, 'car_listing_id');
    }

    public function dealer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dealer_id');
    }

    public function isOwnedByDealer(User $user): bool
    {
        return (int) $this->dealer_id === (int) $user->id;
    }
}