<x-app-layout title="Dealer dashboard">
    <div class="p-4 xl:px-12 py-4 max-w-screen-2xl mx-auto space-y-6">
        <h1 class="text-3xl font-bold text-content-primary">Dealer dashboard</h1>
        <section class="theme-card p-4">
            <p class="text-sm text-content-secondary">Verification</p>
            <p class="text-lg text-content-primary capitalize">{{ $profile?->verification_status->label() ?? 'No profile' }}</p>
            @if ($profile?->business_name)
                <p class="text-content-secondary text-sm">{{ $profile->business_name }}</p>
            @endif
        </section>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="theme-card p-4"><p class="text-sm text-content-secondary">Active ads</p><p class="text-2xl font-bold">{{ $active_ads->count() }}</p></div>
            <div class="theme-card p-4"><p class="text-sm text-content-secondary">Ads pending payment</p><p class="text-2xl font-bold">{{ $pending_payment_ads }}</p></div>
            <div class="theme-card p-4"><p class="text-sm text-content-secondary">Advertisement slots left</p><p class="text-2xl font-bold">{{ $profile?->advertisement_slots ?? 0 }}</p></div>
            <a href="{{ route('dealer.bidding.index') }}" class="theme-card p-4 hover:border-accent"><p class="text-sm text-content-secondary">End user cars</p><p class="theme-link text-sm mt-2">Bid →</p></a>
        </div>
        <section class="theme-card p-4">
            <h2 class="font-semibold mb-3">Formal bids submitted</h2>
            @include('dashboard.partials.dealer-offers-table', ['paginator' => $formal_bids])
        </section>
        <section class="theme-card p-4">
            <h2 class="font-semibold mb-3">Advertisement offers submitted</h2>
            @include('dashboard.partials.dealer-offers-table', ['paginator' => $ad_offers])
        </section>
    </div>
</x-app-layout>