@php
    $statusClass = match ($listing->status->value) {
        'active' => 'text-green-400 border-green-500/30 bg-green-950/30',
        'pending_payment' => 'text-amber-300 border-amber-500/30 bg-amber-950/30',
        'closed', 'expired' => 'text-content-secondary border-surface-border bg-surface-elevated',
        default => 'text-content-secondary border-surface-border',
    };
@endphp
<x-app-layout title="Listing details">
    <div class="p-4 xl:px-12 py-4 max-w-3xl mx-auto space-y-4">
        @if (session('success'))
            <p class="theme-card p-4 text-accent text-sm">{{ session('success') }}</p>
        @endif
        <article class="theme-card p-6 space-y-6">
            <header class="flex flex-wrap justify-between gap-3 items-start">
                <div>
                    <p class="text-sm text-content-secondary uppercase tracking-wide">{{ $listing->listing_type->label() }} listing</p>
                    <h1 class="text-2xl font-bold text-content-primary">
                        {{ $listing->car->year }} {{ $listing->car->maker->name }} {{ $listing->car->model->name }}
                    </h1>
                    <p class="text-content-secondary text-sm">Car #{{ $listing->car_id }}</p>
                </div>
                <span class="theme-badge border capitalize {{ $statusClass }}">{{ $listing->status->label() }}</span>
            </header>
            <dl class="grid gap-3 text-sm">
                @if ($listing->starts_at)
                    <div class="flex justify-between gap-4">
                        <dt class="text-content-secondary">Starts</dt>
                        <dd class="text-content-primary">{{ $listing->starts_at->format('d-m-Y H:i') }}</dd>
                    </div>
                @endif
                @if ($listing->ends_at)
                    <div class="flex justify-between gap-4">
                        <dt class="text-content-secondary">Ends</dt>
                        <dd class="text-content-primary">{{ $listing->ends_at->format('d-m-Y H:i') }}</dd>
                    </div>
                @endif
                @if ($listing->listing_type->value === 'advertisement')
                    <div class="flex justify-between gap-4">
                        <dt class="text-content-secondary">Dealer offers</dt>
                        <dd class="text-content-primary">{{ $listing->allow_dealer_offers ? 'Enabled' : 'Disabled' }}</dd>
                    </div>
                @endif
                @if ($listing->closed_at)
                    <div class="flex justify-between gap-4">
                        <dt class="text-content-secondary">Closed</dt>
                        <dd class="text-content-primary">{{ $listing->closed_at->format('d-m-Y H:i') }}</dd>
                    </div>
                @endif
            </dl>
            @if ($listing->listing_type->value === 'advertisement' && $listing->payments->isNotEmpty())
                <section class="border-t border-surface-border pt-4 space-y-2 text-sm">
                    <h2 class="font-semibold text-content-primary">Payments</h2>
                    <ul class="space-y-2">
                        @foreach ($listing->payments as $payment)
                            <li class="flex justify-between gap-2 items-start">
                                <span class="text-content-secondary">
                                    {{ $payment->created_at->format('d-m-Y') }} — {{ $payment->transaction_reference }}
                                    @if ($payment->rejection_reason)
                                        <span class="block text-red-400 text-xs">Rejected: {{ $payment->rejection_reason }}</span>
                                    @endif
                                </span>
                                <span class="capitalize text-xs theme-badge border">{{ $payment->status->label() }}</span>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif
            <footer class="flex flex-wrap gap-3 pt-2">
                <a href="{{ route('listings.index') }}" class="btn-outline-accent inline-flex items-center px-5 py-2 rounded-md text-sm">All listings</a>
                @can('submitPayment', $listing)
                    <a href="{{ route('listings.payment.create', $listing) }}" class="btn-primary inline-flex items-center px-5 py-2 rounded-md text-sm !w-auto">Pay via bank transfer</a>
                @endcan
                @can('viewReceivedBids', $listing)
                    <a href="{{ route('listings.bids.index', $listing) }}" class="btn-primary inline-flex items-center px-5 py-2 rounded-md text-sm !w-auto">Received bids</a>
                @endcan
                @can('viewReceivedOffers', $listing)
                    <a href="{{ route('listings.offers.index', $listing) }}" class="btn-primary inline-flex items-center px-5 py-2 rounded-md text-sm !w-auto">Received dealer offers</a>
                @endcan
                <a href="{{ route('car.show', $listing->car) }}" class="theme-link text-sm self-center">View public car page</a>
                @can('close', $listing)
                    @if ($listing->status->value === 'active')
                        <form method="POST" action="{{ route('listings.close', $listing) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="text-red-400 hover:text-red-300 text-sm font-medium px-4 py-2">Close bidding</button>
                        </form>
                    @endif
                @endcan
            </footer>
        </article>
    </div>
</x-app-layout>