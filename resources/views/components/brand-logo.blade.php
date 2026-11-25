@props([
    'class' => 'h-11 sm:h-12 md:h-[4.25rem] w-auto max-w-[10.5rem] sm:max-w-[12rem] object-contain object-left',
])
@php
    $png = public_path('assets/images/logo-transparent.png');
    $webp = public_path('assets/images/logo-transparent.webp');
    $version = max(file_exists($png) ? filemtime($png) : 0, file_exists($webp) ? filemtime($webp) : 0);
@endphp
<picture>
    <source srcset="{{ asset('/assets/images/logo-transparent.webp') }}?v={{ $version }}" type="image/webp">
    <img
        src="{{ asset('/assets/images/logo-transparent.png') }}?v={{ $version }}"
        alt="Harry's Auto Hub"
        {{ $attributes->merge(['class' => $class]) }}
        width="280"
        height="90"
        decoding="async"
    />
</picture>