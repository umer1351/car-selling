<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AdvertisementPackage extends Model
{
    /** @use HasFactory<\Database\Factories\AdvertisementPackageFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'duration_days',
        'slots',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'duration_days' => 'integer',
            'slots' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function payments(): HasMany
    {
        return $this->hasMany(ListingPayment::class);
    }

    /**
     * @param  Builder<AdvertisementPackage>  $query
     * @return Builder<AdvertisementPackage>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}