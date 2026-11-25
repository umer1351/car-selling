<x-app-layout title="Listing">
    <div class="p-4 xl:px-12 py-4 max-w-3xl mx-auto space-y-4">
        <article class="theme-card p-6 space-y-4">
            @if ($listing->car->primaryImage)
                <img src="{{ asset('storage/'.$listing->car->primaryImage->image_path) }}" class="w-full max-h-80 object-cover rounded-lg border border-surface-border" alt="">
            @endif
            <header>
                <p class="text-xs uppercase text-content-secondary">{{ $listing->listing_type->label() }}</p>
                <h1 class="text-2xl font-bold text-content-primary">{{ $listing->car->year }} {{ $listing->car->maker->name }} {{ $listing->car->model->name }}</h1>
                <p class="text-content-secondary">{{ $listing->car->city->name ?? '' }}</p>
            </header>
            <dl class="grid gap-2 text-sm">
                <div class="flex justify-between"><dt class="text-content-secondary">Price</dt><dd class="text-accent font-semibold">PKR {{ number_format($listing->car->price) }}</dd></div>
                @if ($listing->listing_type->value === 'advertisement')
                    <div class="flex justify-between"><dt class="text-content-secondary">Dealer offers</dt><dd>{{ $listing->allow_dealer_offers ? 'Enabled' : 'Disabled' }}</dd></div>
                    @if ($listing->ends_at)
                        <div class="flex justify-between"><dt class="text-content-secondary">Advertisement expires</dt><dd>{{ $listing->ends_at->format('d-m-Y') }}</dd></div>
                    @endif
                @else
                    <div class="flex justify-between"><dt class="text-content-secondary">Bidding closes</dt><dd>{{ $listing->ends_at?->format('d-m-Y H:i') }}</dd></div>
                    <div class="flex justify-between"><dt class="text-content-secondary">Offers received</dt><dd>{{ $listing->bids_count }}</dd></div>
                @endif
            </dl>
            @auth
                @if (auth()->user()->isApprovedDealer() && $listing->isBiddingListing() && $listing->acceptsBids())
                    <a href="{{ route('dealer.bidding.show', $listing) }}" class="btn-primary inline-flex !w-auto px-5 py-2 rounded-md text-sm">Place an offer</a>
                @endif
                @if (auth()->user()->isApprovedDealer() && $listing->acceptsDealerOffers())
                    <a href="{{ route('dealer.advertisement-offers.show', $listing) }}" class="btn-primary inline-flex !w-auto px-5 py-2 rounded-md text-sm">Submit advertisement offer</a>
                @endif
            @endauth
            <a href="{{ route('car.show', $listing->car) }}" class="theme-link text-sm">View car details</a>
        </article>
    </div>
</x-app-layout>