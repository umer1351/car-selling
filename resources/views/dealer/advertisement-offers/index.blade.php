<x-app-layout title="Advertisement offers">
    <div class="p-4 xl:px-12 py-4">
        <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
            <h1 class="text-3xl font-bold text-content-primary">Advertisements accepting offers</h1>
            <a href="{{ route('dealer.advertisement-offers.my-offers') }}" class="btn-outline-accent inline-flex items-center px-5 py-2 rounded-md text-sm">My offers</a>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse ($listings as $listing)
                <article class="theme-card overflow-hidden hover:border-accent transition-colors">
                    <a href="{{ route('dealer.advertisement-offers.show', $listing) }}">
                        @if ($listing->car->primaryImage)
                            <img src="{{ asset('storage/'.$listing->car->primaryImage->image_path) }}" alt="" class="w-full h-40 object-cover">
                        @endif
                    </a>
                    <div class="p-4 space-y-2">
                        <h2 class="font-semibold text-content-primary">{{ $listing->car->year }} {{ $listing->car->maker->name }} {{ $listing->car->model->name }}</h2>
                        <p class="text-accent font-bold">PKR {{ number_format($listing->car->price) }}</p>
                        @if ($listing->ends_at)
                            <p class="text-xs text-content-secondary">Ad expires {{ $listing->ends_at->format('d M Y') }}</p>
                        @endif
                        @php $mine = $listing->offers->first(); @endphp
                        @if ($mine)
                            <x-offer-status-badge :status="$mine->status" />
                        @endif
                    </div>
                </article>
            @empty
                <p class="text-content-secondary col-span-full theme-card p-8 text-center">No eligible advertisements right now.</p>
            @endforelse
        </div>
        {{ $listings->links('pagination') }}
    </div>
</x-app-layout>