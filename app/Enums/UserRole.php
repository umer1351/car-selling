<?php

namespace App\Enums;

enum UserRole: string
{
    case Customer = 'customer';
    case Dealer = 'dealer';
    case Admin = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::Customer => 'Customer',
            self::Dealer => 'Dealer',
            self::Admin => 'Administrator',
        };
    }
}