<x-app-layout title="Create bidding listing">
    <x-form-page title="Start bidding listing" description="Select an existing car from your garage and set a closing date.">
        @if ($cars->isEmpty())
            <p class="text-content-secondary">You need at least one car in <a href="{{ route('car.index') }}" class="theme-link">My Cars</a> first.</p>
        @else
            <form method="POST" action="{{ route('listings.bidding.store') }}" class="space-y-5">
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
                <x-input-field name="ends_at" type="datetime-local" label="Bidding closes at" labelClass="font-medium"
                    :value="old('ends_at')" />
                @error('ends_at')
                    <span class="text-red-400 text-sm">{{ $message }}</span>
                @enderror
                <x-form-actions>
                    <x-button type="submit" title="Create bidding listing" customClass="!w-auto px-8" />
                    <a href="{{ route('listings.choose') }}" class="btn-outline-accent inline-flex px-6 py-3 rounded-md text-sm">Back</a>
                </x-form-actions>
            </form>
        @endif
    </x-form-page>
</x-app-layout>