<x-app-layout title="Create advertisement listing">
    <x-form-page
        title="Advertisement listing"
        description="Listings stay in pending payment until you submit bank transfer proof and an admin verifies it."
    >
        @if ($cars->isEmpty())
            <p class="text-content-secondary">Add a car under <a href="{{ route('car.create') }}" class="theme-link">My Cars</a> before advertising.</p>
        @else
            <form method="POST" action="{{ route('listings.advertisement.store') }}" class="space-y-5">
                @csrf
                <div>
                    <label for="car_id" class="theme-label font-medium">Vehicle</label>
                    <select name="car_id" id="car_id" class="theme-input" required>
                        <option value="" hidden selected>Select car</option>
                        @foreach ($cars as $car)
                            <option value="{{ $car->id }}" @selected(old('car_id') == $car->id)>
                                #{{ $car->id }} — {{ $car->year }} {{ $car->maker->name }} {{ $car->model->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('car_id')
                        <span class="text-red-400 text-sm">{{ $message }}</span>
                    @enderror
                </div>
                @if ($canEnableDealerOffers)
                    <div class="flex items-start gap-3">
                        <input type="hidden" name="allow_dealer_offers" value="0">
                        <input type="checkbox" name="allow_dealer_offers" id="allow_dealer_offers" value="1"
                            class="mt-1 h-4 w-4 text-accent bg-surface-elevated border-surface-border rounded focus:ring-accent"
                            @checked(old('allow_dealer_offers'))>
                        <label for="allow_dealer_offers" class="text-content-secondary text-sm">
                            Allow verified dealers to submit offers on this advertisement
                        </label>
                    </div>
                    @error('allow_dealer_offers')
                        <span class="text-red-400 text-sm">{{ $message }}</span>
                    @enderror
                @endif
                <x-form-actions>
                    <x-button type="submit" title="Save advertisement" customClass="!w-auto px-8" />
                    <a href="{{ route('listings.choose') }}" class="btn-outline-accent inline-flex px-6 py-3 rounded-md text-sm">Back</a>
                </x-form-actions>
            </form>
        @endif
    </x-form-page>
</x-app-layout>