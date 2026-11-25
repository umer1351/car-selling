@props(['title' => '', 'maxWidth' => 'max-w-md'])
<div class="flex flex-col justify-center font-[sans-serif] sm:min-h-screen p-4 bg-surface-primary">
    <div class="{{ $maxWidth }} w-full mx-auto theme-card rounded-2xl p-8 shadow-xl shadow-black/40">

        {{-- form header logo and title --}}
        <x-auth.header-form :$title />

        {{-- form content --}}
        {{ $slot }}
    </div>
</div>