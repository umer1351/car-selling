<?php

namespace App\Enums;

enum ListingType: string
{
    case Bidding = 'bidding';
    case Advertisement = 'advertisement';

    public function label(): string
    {
        return match ($this) {
            self::Bidding => 'Bidding',
            self::Advertisement => 'Advertisement',
        };
    }
}