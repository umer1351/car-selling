<?php

namespace App\Enums;

enum CarListingStatus: string
{
    case Draft = 'draft';
    case PendingPayment = 'pending_payment';
    case PendingApproval = 'pending_approval';
    case Active = 'active';
    case Closed = 'closed';
    case Expired = 'expired';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::PendingPayment => 'Pending payment',
            self::PendingApproval => 'Pending approval',
            self::Active => 'Active',
            self::Closed => 'Closed',
            self::Expired => 'Expired',
            self::Rejected => 'Rejected',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this, [self::Closed, self::Expired, self::Rejected], true);
    }

    /** @return list<self> */
    public static function openStatuses(): array
    {
        return [
            self::Draft,
            self::PendingPayment,
            self::PendingApproval,
            self::Active,
        ];
    }
}