<x-app-layout title="My Favourites Cars">
    <div class="theme-section px-4 xl:px-12 py-4 flex flex-grow justify-center">
        <div class="max-w-screen-2xl flex w-full">
            <section class="space-y-2 w-full justify-center flex flex-col">
                <div class="flex flex-col sm:flex-row sm:justify-between gap-2">
                    <h1 class="text-3xl font-bold py-4 md:py-6 text-content-primary">My Favourites Cars</h1>
                    @if($cars->total()>0)
                        <p class="content-center text-content-secondary">Showing {{ $cars->firstItem() }} to {{ $cars->lastItem() }}
                            of {{ $cars->total() }} results
                        </p>
                    @endif
                </div>
                @if ($cars->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
                        @foreach ($cars as $car)
                            <x-car-card :$car :favorite='true' />
                        @endforeach
                    </div>
                @else
                    <div class="theme-card flex w-full justify-center flex-col items-center flex-1 p-12">
                        <p class="text-center text-lg text-content-secondary">No car found in your watchlist.
                            <a href="{{route('home')}}" class="theme-link">View cars</a>
                        </p>
                    </div>
                @endif
                {{ $cars->onEachSide(1)->links('pagination') }}
            </section>
        </div>
    </div>
</x-app-layout>