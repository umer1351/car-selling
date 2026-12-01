@props(['listing'])
@php $car = $listing->car; @endphp
<article class="theme-card overflow-hidden hover:border-accent transition-colors h-full flex flex-col">
    <a href="{{ route('marketplace.show', $listing) }}">
        @if ($car->primaryImage)
            <img src="{{ asset('storage/'.$car->primaryImage->image_path) }}" alt="" class="w-full h-40 object-cover">
        @else
            <div class="h-40 bg-surface-elevated"></div>
        @endif
    </a>
    <div class="p-4 space-y-2 flex-1 flex flex-col">
        <x-posted-by :dealer="$car->isPostedByDealer()" />
        <p class="text-xs uppercase text-content-secondary">{{ $listing->isAdvertisementListing() ? 'Advertisement' : 'Open for dealer bids' }}</p>
        <h2 class="font-semibold text-content-primary">{{ $car->year }} {{ $car->maker->name }} {{ $car->model->name }}</h2>
        <p class="text-accent font-bold">PKR {{ number_format($car->price) }}</p>
        <p class="text-xs text-content-secondary">{{ $car->city->name ?? '' }}</p>
        @if ($listing->listing_type->value === 'advertisement')
            <p class="text-xs text-content-secondary">
                Contact Harry's Auto Hub
                @if ($listing->ends_at)
                    · Expires {{ $listing->ends_at->format('d M Y') }}
                @endif
            </p>
        @else
            <p class="text-xs text-content-secondary">
                Closes {{ $listing->ends_at?->format('d M Y H:i') }}
                · {{ $listing->bids_count ?? 0 }} offer(s)
            </p>
        @endif
    </div>
</article>