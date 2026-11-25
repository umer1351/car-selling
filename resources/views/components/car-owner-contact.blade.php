@props(['phone' => ''])
<div
    class="flex justify-between border-2 border-accent px-4 py-3 max-w-[600px] items-center rounded-full bg-surface-elevated shadow-sm hover:shadow-lg hover:shadow-black/30 duration-500">
    <svg data-lucide="phone" class="w-6 h-6 text-accent"></svg>
    <a href="tel:{{ \Illuminate\Support\Str::mask($phone, '*', -3) }}"
        class="text-accent font-bold flex items-center gap-2 hover:text-accent-hover transition-colors">
        {{ \Illuminate\Support\Str::mask($phone, '*', -3) }}
    </a>
    <button type="button"
        class="bg-accent hover:bg-accent-hover flex items-center text-surface-primary font-bold py-2 px-4 rounded-full duration-500 transition-colors">
        Tap to view
        <svg data-lucide="chevron-right" class="w-4 h-4 ml-2"></svg>
    </button>
</div>