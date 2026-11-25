@props(['title'=>''])
<div class="text-center mb-12 space-y-4">
    <a href="{{ route('home') }}" class="inline-flex justify-center">
        <x-brand-logo class="h-12 sm:h-14 w-auto max-w-[12rem] mx-auto object-contain" />
    </a>
    <h1 class="text-base sm:text-xl font-semibold text-content-primary">{{ $title }}</h1>
</div>