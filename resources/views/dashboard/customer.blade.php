<x-app-layout title="Customer dashboard">
    <div class="p-4 xl:px-12 py-4 max-w-screen-2xl mx-auto space-y-6">
        <h1 class="text-3xl font-bold text-content-primary">My dashboard</h1>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="theme-card p-4"><p class="text-content-secondary text-sm">My cars</p><p class="text-2xl font-bold text-content-primary">{{ $cars_count }}</p></div>
            <div class="theme-card p-4"><p class="text-content-secondary text-sm">Active ads</p><p class="text-2xl font-bold text-accent">{{ $active_ads->count() }}</p></div>
            <div class="theme-card p-4"><p class="text-content-secondary text-sm">Pending payment</p><p class="text-2xl font-bold text-amber-300">{{ $pending_payment_ads->count() }}</p></div>
            <div class="theme-card p-4"><p class="text-content-secondary text-sm">Pending payment reviews</p><p class="text-2xl font-bold text-content-primary">{{ $pending_payments_count }}</p></div>
        </div>
        <div class="grid lg:grid-cols-2 gap-4">
            <section class="theme-card p-4">
                <h2 class="font-semibold text-content-primary mb-3">Active advertisements</h2>
                <ul class="text-sm space-y-2">
                    @forelse ($active_ads as $listing)
                        <li class="flex justify-between gap-2">
                            <span>{{ $listing->car->maker->name }} {{ $listing->car->model->name }}</span>
                            <span class="text-content-secondary">{{ $listing->ends_at?->format('d M Y') ?? '—' }}</span>
                            <a href="{{ route('listings.show', $listing) }}" class="theme-link text-xs">View</a>
                        </li>
                    @empty
                        <li class="text-content-secondary">No active ads.</li>
                    @endforelse
                </ul>
            </section>
            <section class="theme-card p-4">
                <h2 class="font-semibold text-content-primary mb-3">Bidding listings</h2>
                <ul class="text-sm space-y-2">
                    @forelse ($bidding_listings as $listing)
                        <li class="flex justify-between gap-2">
                            <span class="capitalize">{{ $listing->status->label() }}</span>
                            <a href="{{ route('listings.bids.index', $listing) }}" class="theme-link text-xs">Received bids</a>
                        </li>
                    @empty
                        <li class="text-content-secondary">No bidding listings.</li>
                    @endforelse
                </ul>
            </section>
        </div>
        <section class="theme-card p-4 overflow-x-auto">
            <h2 class="font-semibold mb-3">Recent dealer bids on your cars</h2>
            @include('dashboard.partials.offer-bid-table', ['rows' => $recent_bids, 'amountLabel' => 'Bid'])
        </section>
        <section class="theme-card p-4 overflow-x-auto">
            <h2 class="font-semibold mb-3">Recent advertisement offers</h2>
            @include('dashboard.partials.offer-bid-table', ['rows' => $recent_offers, 'amountLabel' => 'Offer'])
        </section>
    </div>
</x-app-layout>