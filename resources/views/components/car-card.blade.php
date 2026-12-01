@props([ 'car' => [],'favorite' => false])
<div class="w-full min-w-[200px] max-w- border h-full flex flex-col rounded-lg theme-card shadow-sm hover:shadow-xl hover:shadow-black/40 hover:scale-105 transition-all duration-300 cursor-pointer">
    {{-- image --}}
   <div class="overflow-hidden rounded-t-lg sm:min-h-[200px] bg-surface-elevated">
    <a href="{{ route('car.show', $car) }}" class="block">
        @php $thumb = \App\Services\CarImageService::imageUrl($car->primaryImage?->image_path); @endphp
        @if ($thumb)
            <img src="{{ $thumb }}" alt="" class="w-full h-40 sm:min-h-[200px] object-cover">
        @else
            <div class="w-full h-40 sm:min-h-[200px] flex items-center justify-center text-xs text-content-secondary">No Image</div>
        @endif
    </a>
   </div>
   {{-- details --}}
   <div class="p-4 space-y-2 flex justify-between flex-col">
    {{-- city and favorite --}}
    <div class="flex items-center justify-between ">
        <p class="text-sm text-content-secondary">{{ $car->city->name }}</p>
        <button type="button" class="{{ $favorite && 'opacity-50'}} hover:opacity-100 hover:scale-110 transition-all duration-300" aria-label="Favourite">
            <svg data-lucide="heart" class="w-5 h-5 {{ $favorite ? 'fill-red-500 text-red-500' : 'text-content-secondary' }}"></svg>
        </button>
    </div>
    {{-- name --}}
    <x-posted-by :dealer="$car->isPostedByDealer()" />
    <h2 class="font-semibold text-content-primary">{{ $car->year }} - {{ $car->maker->name  }} {{ $car->model->name }}</h2>
    <p class="font-semibold text-lg text-accent">${{ $car->price }}</p>
    <div class="flex flex-wrap gap-2">
        <div class="w-full border-t border-surface-border my-2"></div>
        <span class="theme-badge">
            {{ $car->carType->name }}
        </span>
        <span class="theme-badge">
            {{ $car->fuelType->name }}
        </span>
    </div>
   </div>
</div>