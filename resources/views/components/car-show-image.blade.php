@props(['car' => null, 'primaryImage' => '', 'images' => [], 'imageTitle' => ''])
@php
    use App\Services\CarImageService;
    $resolvedImages = collect($images)->filter(function ($image) {
        return CarImageService::imageUrl($image->image_path) !== null;
    });
    $primaryPath = $primaryImage && CarImageService::imageUrl($primaryImage)
        ? $primaryImage
        : ($resolvedImages->first()?->image_path ?? null);
    $primaryUrl = CarImageService::imageUrl($primaryPath);
@endphp
<div class="flex flex-col lg:flex-row gap-4 w-full" data-car-gallery>
    <div class="rounded-lg w-full lg:flex-1 min-h-[240px] md:min-h-[360px] border border-surface-border bg-surface-card overflow-hidden">
        @if ($primaryUrl)
            <img id="car-gallery-main" class="w-full h-full min-h-[240px] md:min-h-[360px] object-cover" src="{{ $primaryUrl }}" alt="{{ $imageTitle }}">
        @else
            <div class="w-full min-h-[240px] md:min-h-[360px] flex flex-col items-center justify-center gap-2 text-content-secondary bg-surface-elevated">
                <svg data-lucide="image" class="w-12 h-12"></svg>
                <span class="text-sm">No image available</span>
            </div>
        @endif
    </div>
    @if ($resolvedImages->count() > 1)
        <div class="flex flex-row lg:flex-col gap-2 overflow-x-auto lg:overflow-y-auto lg:max-w-[220px] lg:max-h-[420px] pb-1">
            @foreach ($resolvedImages as $image)
                @php $thumbUrl = CarImageService::imageUrl($image->image_path); @endphp
                <button type="button"
                    class="car-gallery-thumb shrink-0 rounded-lg border overflow-hidden hover:border-accent transition-colors {{ $image->image_path === $primaryPath ? 'border-accent ring-2 ring-accent/40' : 'border-surface-border' }}"
                    data-full="{{ $thumbUrl }}">
                    <img class="h-24 w-32 lg:w-full object-cover" src="{{ $thumbUrl }}" alt="{{ $imageTitle }} thumbnail">
                </button>
            @endforeach
        </div>
    @endif
</div>
@if ($primaryUrl && $resolvedImages->count() > 1)
<script>
    (function () {
        const main = document.getElementById('car-gallery-main');
        document.querySelectorAll('.car-gallery-thumb').forEach((button) => {
            button.addEventListener('click', () => {
                const url = button.getAttribute('data-full');
                if (main && url) main.src = url;
                document.querySelectorAll('.car-gallery-thumb').forEach((el) => {
                    el.classList.remove('border-accent', 'ring-2', 'ring-accent/40');
                    el.classList.add('border-surface-border');
                });
                button.classList.add('border-accent', 'ring-2', 'ring-accent/40');
                button.classList.remove('border-surface-border');
            });
        });
    })();
</script>
@endif