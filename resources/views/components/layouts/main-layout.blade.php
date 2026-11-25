@props(['title' => ''])
<div class="relative overflow-x-auto h-full theme-card">
    <h1 class="text-2xl font-semibold text-content-primary px-4 pt-4">{{ $title }}</h1>
    {{ $slot }}
</div>