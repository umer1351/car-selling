<?php

namespace App\Models;

use App\Enums\DealerVerificationStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DealerProfile extends Model
{
    /** @use HasFactory<\Database\Factories\DealerProfileFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'business_name',
        'contact_person',
        'business_phone',
        'business_email',
        'business_address',
        'city_id',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'verification_status' => DealerVerificationStatus::class,
            'advertisement_slots' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function isApproved(): bool
    {
        return $this->verification_status === DealerVerificationStatus::Approved;
    }

    public function isPending(): bool
    {
        return $this->verification_status === DealerVerificationStatus::Pending;
    }
}