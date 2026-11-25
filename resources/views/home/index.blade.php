<x-app-layout title="Home">
    <x-home.hero-section/>
    <div class="theme-section px-4 xl:px-12 py-4">
        <div class="max-w-screen-2xl mx-auto">
            <x-home.search-form/>
            <section class="space-y-4">
                <div class="flex flex-wrap justify-between items-center gap-3">
                    <h2 class="text-3xl font-bold py-2 md:py-4 text-content-primary">Featured paid advertisements</h2>
                    <a href="{{ route('marketplace.index') }}" class="btn-outline-accent px-4 py-2 rounded-md text-sm">Full marketplace</a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
                    @foreach ($listings as $listing)
                        <x-marketplace-listing-card :listing="$listing" />
                    @endforeach
                </div>
                {{ $listings->onEachSide(0)->links('pagination') }}
            </section>
            @if ($legacyCars->isNotEmpty())
                <section class="space-y-2 mt-10">
                    <h2 class="text-2xl font-bold text-content-primary">Legacy listings</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
                        @foreach ($legacyCars as $car)
                            <x-car-card :$car />
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </div>
</x-app-layout>