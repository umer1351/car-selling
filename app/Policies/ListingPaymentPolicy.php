<?php

namespace App\Policies;

use App\Models\ListingPayment;
use App\Models\User;

class ListingPaymentPolicy
{
    public function viewAnyAdmin(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, ListingPayment $payment): bool
    {
        return $user->isAdmin() || $payment->listing->isOwnedBy($user);
    }

    public function create(User $user): bool
    {
        return $user->isCustomer() || $user->isApprovedDealer();
    }

    public function viewProof(User $user, ListingPayment $payment): bool
    {
        return $user->isAdmin();
    }

    public function verify(User $user, ListingPayment $payment): bool
    {
        return $user->isAdmin() && $payment->isPending();
    }

    public function reject(User $user, ListingPayment $payment): bool
    {
        return $user->isAdmin() && $payment->isPending();
    }
}