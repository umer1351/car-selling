<x-app-layout title="Create advertisement listing">
    <x-form-page
        title="Advertisement listing"
        description="Buyers see this as an advertisement and contact Harry's Auto Hub. There is no bidding. You have {{ $advertisementSlots }} advertisement slot(s) left. With no slots, upload a transfer receipt for 5 cars (500 AED), 10 cars (1000 AED), or 15 cars (1300 AED)."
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
                <x-form-actions>
                    <x-button type="submit" title="Save advertisement" customClass="!w-auto px-8" />
                    <a href="{{ route('listings.choose') }}" class="btn-outline-accent inline-flex px-6 py-3 rounded-md text-sm">Back</a>
                </x-form-actions>
            </form>
        @endif
    </x-form-page>
</x-app-layout>