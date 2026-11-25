@props(['status'])
@php
    $offerStatus = $status instanceof \App\Enums\ListingOfferStatus ? $status : \App\Enums\ListingOfferStatus::from($status);
    $class = match ($offerStatus) {
        \App\Enums\ListingOfferStatus::Accepted => 'text-green-400 border-green-500/30 bg-green-950/30',
        \App\Enums\ListingOfferStatus::Rejected => 'text-red-400 border-red-500/30 bg-red-950/30',
        \App\Enums\ListingOfferStatus::Withdrawn => 'text-content-secondary border-surface-border',
        default => 'text-amber-300 border-amber-500/30 bg-amber-950/30',
    };
@endphp
<span class="theme-badge border {{ $class }}">{{ $offerStatus->label() }}</span>