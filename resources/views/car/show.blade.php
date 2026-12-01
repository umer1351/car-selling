<x-app-layout title="Car Detail">

    <main class="max-w-screen-2xl mx-auto h-full flex-grow w-full p-2 md:p-4 space-y-4">
        <div class="py-4">
            <h1 class="text-3xl font-bold text-content-primary">{{$car->maker->name}} {{$car->model->name}} - {{$car->year}}</h1>
            <div class="mt-2"><x-posted-by :dealer="$car->isPostedByDealer()" /></div>
            <p class="text-content-secondary">{{$car->city->name}} - {{$car->published_at}}</p>
        </div>
        <div class="flex gap-4 flex-col xl:flex-row">
            <x-car-show-image
                :car="$car"
                :primaryImage="$car->primaryImage?->image_path ?? ''"
                :images="$car->images"
                :imageTitle="$car->model->name"
            />

            <div class="theme-card p-4 md:p-8 xl:max-w-[500px] w-full flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <p class="text-3xl font-bold py-4 text-accent">${{$car->price}}</p>
                    <div class="flex gap-2">
                        @can('edit', $car)
                            <a href="{{ route('car.edit', $car) }}" class="text-accent hover:text-accent-hover transition-colors" aria-label="Edit listing">
                                <svg data-lucide="pencil" class="w-6 h-6"></svg>
                            </a>
                        @endcan
                        <button type="button"
                            class="{{ $favorite && 'opacity-50' }} hover:opacity-100 hover:scale-110 transition-all duration-300">
                            <svg data-lucide="heart"
                                class="w-5 h-5 {{ $favorite ? 'fill-red-500 text-red-500' : 'text-content-secondary' }}"></svg>
                        </button>
                    </div>
                </div>
                <hr class="border-surface-border">
                <x-car-detail :$car/>
                <hr class="border-surface-border">

                @php
                    $viewer = auth()->user();
                    $canSeeOwner = $viewer && ($viewer->isAdmin() || $viewer->id === $car->user_id);
                @endphp

                @if ($canSeeOwner)
                    <x-car-owner-profile
                        :name="$car->owner->name"
                        :totalCars="$car->owner->cars()->count()"
                    />
                    <x-car-owner-contact :phone="$car->phone??$car->owner->phone" />
                @else
                    <x-admin-contact :intent="$car->isPostedByDealer() ? 'advertisement' : 'purchase'" />
                @endif
            </div>
        </div>
        <x-car-description :carDescription="$car->description"/>
        <x-car-spectification :carFeatures="$car->features" />
    </main>

</x-app-layout>