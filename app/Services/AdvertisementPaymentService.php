<?php

namespace App\Services;

use App\Enums\CarListingStatus;
use App\Enums\ListingPaymentStatus;
use App\Enums\ListingType;
use App\Models\AdvertisementPackage;
use App\Models\CarListing;
use App\Models\DealerProfile;
use App\Models\ListingPayment;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class AdvertisementPaymentService
{
    public function __construct(
        private readonly AdvertisementListingExpiryService $expiryService
    ) {}

    public function assertPayerCanPay(User $user, CarListing $listing): void
    {
        if (! $listing->isOwnedBy($user)) {
            throw ValidationException::withMessages([
                'listing' => ['You can only pay for your own listings.'],
            ]);
        }

        if ($listing->listing_type !== ListingType::Advertisement) {
            throw ValidationException::withMessages([
                'listing' => ['Only advertisement listings require payment.'],
            ]);
        }

        if ($user->isDealer() && ! $user->isApprovedDealer()) {
            throw ValidationException::withMessages([
                'listing' => ['Pending dealers cannot submit advertisement payments.'],
            ]);
        }

        if ($listing->status !== CarListingStatus::PendingPayment) {
            throw ValidationException::withMessages([
                'listing' => ['This listing is not awaiting payment.'],
            ]);
        }

        if ($listing->payments()->where('status', ListingPaymentStatus::Verified)->exists()) {
            throw ValidationException::withMessages([
                'listing' => ['This listing already has a verified payment.'],
            ]);
        }

        if ($listing->payments()->where('status', ListingPaymentStatus::Pending)->exists()) {
            throw ValidationException::withMessages([
                'listing' => ['A payment is already pending verification for this listing.'],
            ]);
        }
    }

    public function submitPayment(
        User $user,
        CarListing $listing,
        AdvertisementPackage $package,
        string $transactionReference,
        UploadedFile $proof
    ): ListingPayment {
        $this->assertPayerCanPay($user, $listing);

        if (! $package->is_active) {
            throw ValidationException::withMessages([
                'advertisement_package_id' => ['The selected package is not available.'],
            ]);
        }

        $path = $proof->store('payment-proofs', 'local');

        return DB::transaction(function () use ($user, $listing, $package, $transactionReference, $path) {
            $listing = CarListing::query()->lockForUpdate()->findOrFail($listing->id);

            $this->assertPayerCanPay($user, $listing);

            $payment = new ListingPayment([
                'transaction_reference' => $transactionReference,
                'proof_path' => $path,
            ]);
            $payment->car_listing_id = $listing->id;
            $payment->user_id = $user->id;
            $payment->advertisement_package_id = $package->id;
            $payment->amount = $package->price;
            $payment->status = ListingPaymentStatus::Pending;
            $payment->save();

            return $payment->fresh(['package', 'listing']);
        });
    }

    public function verifyPayment(User $admin, ListingPayment $payment): ListingPayment
    {
        if (! $admin->isAdmin()) {
            abort(403);
        }

        return DB::transaction(function () use ($admin, $payment) {
            $payment = ListingPayment::query()->lockForUpdate()->findOrFail($payment->id);

            if ($payment->status !== ListingPaymentStatus::Pending) {
                throw ValidationException::withMessages([
                    'payment' => ['Only pending payments can be verified.'],
                ]);
            }

            $listing = CarListing::query()->lockForUpdate()->findOrFail($payment->car_listing_id);

            if ($listing->listing_type !== ListingType::Advertisement) {
                throw ValidationException::withMessages([
                    'payment' => ['Payment is not linked to an advertisement listing.'],
                ]);
            }

            if ($listing->status !== CarListingStatus::PendingPayment) {
                throw ValidationException::withMessages([
                    'payment' => ['This listing is no longer eligible for activation.'],
                ]);
            }

            $otherVerified = ListingPayment::query()
                ->where('car_listing_id', $listing->id)
                ->where('status', ListingPaymentStatus::Verified)
                ->where('id', '!=', $payment->id)
                ->exists();

            if ($otherVerified) {
                throw ValidationException::withMessages([
                    'payment' => ['This listing already has a verified payment.'],
                ]);
            }

            $package = $payment->package()->firstOrFail();
            $startsAt = now();
            $endsAt = $startsAt->copy()->addDays($package->duration_days);

            $payment->forceFill([
                'status' => ListingPaymentStatus::Verified,
                'verified_by' => $admin->id,
                'verified_at' => now(),
            ])->save();

            $listing->forceFill([
                'status' => CarListingStatus::Active,
                'starts_at' => $startsAt,
                'ends_at' => $endsAt,
                'published_at' => $startsAt,
            ])->save();

            $listing->car()->update(['published_at' => $startsAt]);

            $extraSlots = max(0, (int) $package->slots - 1);
            if ($extraSlots > 0) {
                $profile = DealerProfile::query()
                    ->where('user_id', $payment->user_id)
                    ->lockForUpdate()
                    ->first();

                if ($profile) {
                    $profile->increment('advertisement_slots', $extraSlots);
                }
            }

            return $payment->fresh(['listing', 'package', 'verifiedBy']);
        });
    }

    public function rejectPayment(User $admin, ListingPayment $payment, string $reason): ListingPayment
    {
        if (! $admin->isAdmin()) {
            abort(403);
        }

        return DB::transaction(function () use ($admin, $payment, $reason) {
            $payment = ListingPayment::query()->lockForUpdate()->findOrFail($payment->id);

            if ($payment->status !== ListingPaymentStatus::Pending) {
                throw ValidationException::withMessages([
                    'payment' => ['Only pending payments can be rejected.'],
                ]);
            }

            $payment->forceFill([
                'status' => ListingPaymentStatus::Rejected,
                'rejected_by' => $admin->id,
                'rejected_at' => now(),
                'rejection_reason' => $reason,
            ])->save();

            return $payment->fresh(['listing', 'rejectedBy']);
        });
    }

    public function deleteProofFile(ListingPayment $payment): void
    {
        if ($payment->proof_path && Storage::disk('local')->exists($payment->proof_path)) {
            Storage::disk('local')->delete($payment->proof_path);
        }
    }
}