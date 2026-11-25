@props(['title', 'description' => null])
<div class="p-4 xl:px-12 py-4 max-w-3xl mx-auto">
    <section class="theme-card p-6 md:p-8 space-y-6">
        <header class="space-y-2">
            <h1 class="text-2xl font-bold text-content-primary">{{ $title }}</h1>
            @if ($description)
                <p class="text-content-secondary text-sm">{{ $description }}</p>
            @endif
        </header>
        {{ $slot }}
    </section>
</div>