<section class="flex flex-col sm:flex-row sm:justify-between min-h-[calc(100vh-100px)] max-h-[1000px] bg-gradient-to-b from-surface-secondary via-surface-elevated to-surface-primary border-b border-surface-border">

    <div class="max-w-screen-2xl mx-auto flex items-center flex-col sm:flex-row w-full gap-6 lg:gap-10 px-4 sm:px-8 py-8">
        {{-- title --}}
        <div class="flex flex-col justify-center p-4 sm:p-8 space-y-4 text-center sm:text-left flex-1">
            <h1 class="text-4xl sm:text-5xl font-extrabold text-content-primary drop-shadow-lg leading-tight">
                <span class="text-accent">Harry's Auto Hub</span>
                Explore Cars Like Never Before
            </h1>
            <p class="text-content-secondary text-base sm:text-lg max-w-xl">Get the best deals on cars, from sedans to SUVs. Find your dream car today!</p>
            <div class="max-w-sm flex gap-4 justify-center sm:justify-start mx-auto sm:mx-0">
                <a href="{{ route('car.create') }}" class="w-full">
                    <x-button title="Sell Car" customClass="btn-primary shadow-2xl flex items-center justify-center w-full gap-2 transition-transform transform hover:scale-105">
                        <x-slot:leftIcon>
                            <svg data-lucide="badge-dollar-sign" class="w-4 h-4 ml-2"></svg>
                        </x-slot:leftIcon>
                    </x-button>
                </a>
                <a href="{{ route('car.search') }}" class="w-full">
                    <x-button title="Buy Car"
                    customClass="btn-outline-accent shadow-2xl flex items-center justify-center w-full transition-transform transform hover:scale-105">
                    <x-slot:leftIcon>
                        <svg data-lucide="check" class="w-4 h-4 mr-2"></svg>
                    </x-slot:leftIcon>
                </x-button>
            </a>
            </div>
        </div>
        {{-- hero car (transparent cutout) --}}
        <div class="flex-1 flex justify-center sm:justify-end items-center w-full max-w-xl lg:max-w-2xl">
            <picture>
                <source srcset="{{ asset('/assets/images/car-hero-transparent.webp') }}" type="image/webp">
                <img
                    src="{{ asset('/assets/images/car-hero-transparent.png') }}"
                    alt="Featured luxury car"
                    class="w-full max-w-md sm:max-w-lg lg:max-w-2xl h-auto object-contain select-none pointer-events-none"
                    width="960"
                    height="540"
                    loading="eager"
                    decoding="async"
                />
            </picture>
        </div>
    </div>
</section>