@props(['intent' => 'purchase'])

@php
    $email = config('harrys.email');
    $phone = config('harrys.phone');
    $instagram = config('harrys.instagram');
    $subject = match ($intent) {
        'advertisement' => 'Advertisement enquiry',
        'bid' => 'Dealer enquiry about a customer car',
        default => 'Purchase enquiry',
    };
@endphp

<div {{ $attributes->merge(['class' => 'space-y-2 text-sm border-t border-surface-border pt-4']) }}>
    @if ($intent === 'advertisement')
        <p class="font-semibold text-content-primary">Contact Harry's Auto Hub</p>
        <p class="text-content-secondary">This is a dealer advertisement. Showroom details stay hidden. There is no direct purchase and no call to the dealer. Contact us about this car.</p>
    @elseif ($intent === 'bid')
        <p class="font-semibold text-content-primary">Message Harry's to close the deal</p>
        <p class="text-content-secondary">The seller's name and contact details are hidden. Place your bid, then message Harry's Auto Hub. We contact you and close the deal.</p>
    @else
        <p class="font-semibold text-content-primary">Purchase through Harry's Auto Hub</p>
        <p class="text-content-secondary">This car was posted by an end user. Seller details are hidden. Contact Harry's Auto Hub to purchase it.</p>
    @endif
    <p><a class="theme-link" href="mailto:{{ $email }}?subject={{ rawurlencode($subject) }}">{{ $email }}</a></p>
    <p><a class="theme-link" href="tel:{{ $phone }}">{{ $phone }}</a></p>
    <p><a class="theme-link" href="{{ $instagram }}" target="_blank" rel="noopener noreferrer">Instagram</a></p>
</div>
