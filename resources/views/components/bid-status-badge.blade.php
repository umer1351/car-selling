@props(['status'])
@php
    $bidStatus = $status instanceof \App\Enums\CarBidStatus ? $status : \App\Enums\CarBidStatus::from($status);
    $class = match ($bidStatus) {
        \App\Enums\CarBidStatus::Accepted => 'text-green-400 border-green-500/30 bg-green-950/30',
        \App\Enums\CarBidStatus::Rejected => 'text-red-400 border-red-500/30 bg-red-950/30',
        \App\Enums\CarBidStatus::Withdrawn => 'text-content-secondary border-surface-border',
        default => 'text-amber-300 border-amber-500/30 bg-amber-950/30',
    };
@endphp
<span class="theme-badge border {{ $class }}">{{ $bidStatus->label() }}</span>