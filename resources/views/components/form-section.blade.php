@props(['title' => null])
<div class="space-y-4">
    @if ($title)
        <h2 class="text-lg font-semibold text-content-primary border-b border-surface-border pb-2">{{ $title }}</h2>
    @endif
    {{ $slot }}
</div>