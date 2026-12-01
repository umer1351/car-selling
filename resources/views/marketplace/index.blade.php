<x-app-layout title="Marketplace">
    <div class="p-4 xl:px-12 py-4 max-w-screen-2xl mx-auto space-y-6">
        <header class="flex flex-wrap justify-between gap-3 items-end">
            <div>
                <h1 class="text-3xl font-bold text-content-primary">Marketplace</h1>
                <p class="text-content-secondary text-sm">
                    @if ($dealerView)
                        End-user cars only. Bid here, then message Harry's Auto Hub to close the deal.
                    @else
                        Dealer advertisements and end-user cars. Purchases go through Harry's Auto Hub.
                    @endif
                </p>
            </div>
            @unless ($dealerView)
            <div class="flex gap-2">
                <a href="{{ route('marketplace.index', ['type' => 'advertisement']) }}" class="px-4 py-2 rounded-md text-sm {{ $type === 'advertisement' ? 'btn-primary !w-auto' : 'btn-outline-accent' }}">Advertisements</a>
                <a href="{{ route('marketplace.index', ['type' => 'bidding']) }}" class="px-4 py-2 rounded-md text-sm {{ $type === 'bidding' ? 'btn-primary !w-auto' : 'btn-outline-accent' }}">End user cars</a>
            </div>
            @endunless
        </header>
        <form method="GET" class="theme-card p-4 grid sm:grid-cols-2 lg:grid-cols-5 gap-3 text-sm">
            <input type="hidden" name="type" value="{{ $type }}">
            <div>
                <label class="theme-label">Maker</label>
                <select name="maker_id" class="theme-input">
                    <option value="">Any</option>
                    @foreach ($makers as $maker)
                        <option value="{{ $maker->id }}" @selected(request('maker_id') == $maker->id)>{{ $maker->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="theme-label">City</label>
                <select name="city_id" class="theme-input">
                    <option value="">Any</option>
                    @foreach ($cities as $city)
                        <option value="{{ $city->id }}" @selected(request('city_id') == $city->id)>{{ $city->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="theme-label">Price from</label>
                <input type="number" name="price_from" class="theme-input" value="{{ request('price_from') }}" min="0">
            </div>
            <div>
                <label class="theme-label">Price to</label>
                <input type="number" name="price_to" class="theme-input" value="{{ request('price_to') }}" min="0">
            </div>
            <div>
                <label class="theme-label">Sort</label>
                <select name="sort" class="theme-input">
                    <option value="newest" @selected(request('sort', 'newest') === 'newest')>Newest</option>
                    <option value="price_asc" @selected(request('sort') === 'price_asc')>Price low</option>
                    <option value="price_desc" @selected(request('sort') === 'price_desc')>Price high</option>
                    <option value="ending_soon" @selected(request('sort') === 'ending_soon')>Ending soon</option>
                </select>
            </div>
            <div class="sm:col-span-2 lg:col-span-5">
                <button type="submit" class="btn-primary !w-auto px-6 py-2 rounded-md text-sm">Apply filters</button>
            </div>
        </form>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @forelse ($listings as $listing)
                <x-marketplace-listing-card :listing="$listing" />
            @empty
                <p class="col-span-full theme-card p-10 text-center text-content-secondary">No listings match your filters.</p>
            @endforelse
        </div>
        {{ $listings->links('pagination') }}
    </div>
</x-app-layout>