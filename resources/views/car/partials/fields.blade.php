@props(['car' => null])
<x-form-section title="Vehicle details">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <x-maker-selector label="Maker" :value="$car?->maker_id" />
        <x-model-selector label="Model" :value="$car?->model_id" />
        <x-input-field name="year" placeholder="Year" label="Year" labelClass="font-medium" :value="old('year', $car?->year)" />
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <x-input-field name="price" placeholder="Price" label="Price" labelClass="font-medium" :value="old('price', $car?->price)" />
        <x-input-field name="vin" placeholder="VIN" label="VIN" labelClass="font-medium" :value="old('vin', $car?->vin)" />
        <x-input-field name="mileage" placeholder="Mileage" label="Mileage" labelClass="font-medium" :value="old('mileage', $car?->mileage)" />
    </div>
    <x-car-type-selector type="radio" :value="old('car_type_id', $car?->car_type_id)" />
    <x-fuel-type-selector type="radio" :value="old('fuel_type_id', $car?->fuel_type_id)" />
</x-form-section>
<x-form-section title="Location &amp; contact">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <x-state-selector label="State/Region" :value="old('state_id', $car?->city?->state_id)" />
        <x-city-selector label="City" :value="old('city_id', $car?->city_id)" />
        <x-input-field name="address" placeholder="Address" label="Address" labelClass="font-medium" :value="old('address', $car?->address)" />
        <x-input-field name="phone" placeholder="Phone" label="Phone" labelClass="font-medium" :value="old('phone', $car?->phone)" />
    </div>
</x-form-section>
<x-form-section title="Description">
    <div>
        <label for="description" class="theme-label font-medium">Car description</label>
        <textarea name="description" id="description" rows="8" placeholder="Enter car description"
            class="theme-textarea">{{ old('description', $car?->description) }}</textarea>
        @error('description')
            <span class="text-red-500 text-sm">{{ $message }}</span>
        @enderror
    </div>
</x-form-section>