<x-app-layout title="Create listing">
    <div class="p-4 xl:px-12 py-8 max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-content-primary mb-6">Choose listing type</h1>
        <div class="grid md:grid-cols-2 gap-6">
            @can('createBidding', App\Models\CarListing::class)
                <a href="{{ route('listings.bidding.create') }}" class="theme-card p-8 hover:border-accent transition-colors group">
                    <svg data-lucide="gavel" class="w-10 h-10 text-accent mb-4"></svg>
                    <h2 class="text-xl font-semibold text-content-primary group-hover:text-accent">Open for dealer bids</h2>
                    <p class="text-content-secondary text-sm mt-2">Post your car so approved dealers can bid. Your contact details stay hidden. Harry's closes the deal.</p>
                </a>
            @endcan
            @can('createAdvertisement', App\Models\CarListing::class)
                <a href="{{ route('listings.advertisement.create') }}" class="theme-card p-8 hover:border-accent transition-colors group">
                    <svg data-lucide="megaphone" class="w-10 h-10 text-accent mb-4"></svg>
                    <h2 class="text-xl font-semibold text-content-primary group-hover:text-accent">Paid advertisement</h2>
                    <p class="text-content-secondary text-sm mt-2">Advertise a showroom car. Buyers contact Harry's Auto Hub. There is no bidding on these cars. Pay by receipt: 5 cars 500 AED, 10 cars 1000 AED, or 15 cars 1300 AED.</p>
                </a>
            @endcan
        </div>
        <div class="mt-8">
            <a href="{{ route('listings.index') }}" class="theme-link text-sm">View my listings</a>
        </div>
    </div>
</x-app-layout>