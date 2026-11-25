<x-app-layout title="Car Detail">
    <main class="max-w-screen-2xl mx-auto h-full flex-grow w-full p-2 md:p-4 space-y-4">
        <section class="py-4 space-y-4 md:gap-2 flex flex-col w-full justify-between md:flex-row md:items-center">
            <div>
                <h1 class="text-3xl font-bold md:text-nowrap text-content-primary">Define Your Search Criteria</h1>
            </div>
            <div class="w-full md:max-w-[500px] gap-2 flex-col md:flex-row flex">
               <form action="{{ route('car.search') }}" method="GET" class="w-full md:max-w-[500px] gap-2 flex-col md:flex-row flex">
                <x-input-field name="search" placeholder="Search" :value="request('search')" />
                <div class="md:max-w-[200px] w-full">
                    <x-selector name="orderBy" placeholder="Order By" :items="$orderBy" :value="request('orderBy')"/>
                </div>
               </form>
            </div>
        </section>
        <section class="flex flex-col md:flex-row gap-4">
            <form action="{{ route('car.search') }}" method="GET"
                class="md:max-w-[350px] w-full h-full flex flex-col gap-6 theme-card p-4">
                <div class="p-4 border-2 border-dashed border-surface-border rounded-lg">
                    <h2 class="text-xl md:text-nowrap text-content-primary">Total Result: <span
                            class="font-bold text-accent">{{ $cars->total() }}</span> Cars</h2>
                </div>
                <h2 class="text-xl font-bold text-nowrap text-content-primary">By Categories</h2>
                <div class="w-full flex flex-col gap-2">
                    <x-model-selector label="Model" :value="request('model_id')"/>
                     <x-car-type-selector label="Car Type" :value="request('car_type_id')" />
                     <x-maker-selector label="Maker" :value="request('maker_id')" />
                    <div>
                        <h3 class="theme-label font-medium">Year</h3>
                        <div class="flex gap-2">
                            <x-input-field name="yearFrom" placeholder="Year from" :value="request('yearFrom')"/>
                            <x-input-field name="yearTo" placeholder="Year to" :value="request('yearTo')"/>
                        </div>
                    </div>
                    <div>
                        <h3 class="theme-label font-medium">Price</h3>
                        <div class="flex gap-2">
                            <x-input-field name="priceFrom" placeholder="Price from" :value="request('priceFrom')"/>
                            <x-input-field name="priceTo" placeholder="Price to" :value="request('priceTo')"/>
                        </div>
                    </div>
                    <x-state-selector label="State/Region" :value="request('state_id')"/>
                    <x-city-selector label="City" :value="request('city_id')" />
                    <x-fuel-type-selector label="Fuel Type" :value="request('fuel_type_id')"/>
                    <div class="flex gap-2">
                        <a href="{{ route('car.search') }}" class="w-full">
                            <x-button title="Reset" customClass="btn-outline-accent" />
                        </a>
                        <x-button title="Search" type="submit" />
                    </div>
                </div>
            </form>
            @if ($cars->isEmpty())
            <div class="min-h-[500px] flex flex-col gap-4 md:gap-8 justify-center items-center theme-card text-content-secondary rounded-lg p-6 w-full">
                <svg data-lucide="search" class="w-12 h-12 text-content-secondary mb-4"></svg>
                <h2 class="text-2xl font-semibold text-content-primary">No Results Found</h2>
                <p class="text-center">We couldn't find any results for your search. Please try adjusting your search criteria or check back later.</p>
            </div>
            @else
            <div class="flex flex-col gap-2 md:gap-6 justify-between flex-1">
                <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                    @foreach ($cars as $car)
                        <x-car-card :$car />
                    @endforeach
                </div>
                {{ $cars->onEachSide(0)->links('pagination') }}
            </div>
            @endif
        </section>
    </main>
</x-app-layout>