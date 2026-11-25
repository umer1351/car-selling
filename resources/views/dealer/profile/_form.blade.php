@props(['profile' => null])

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <x-input-field name="business_name" label="Business name" labelClass="font-medium"
        :value="old('business_name', $profile?->business_name)" placeholder="Business name" />
    <x-input-field name="contact_person" label="Contact person" labelClass="font-medium"
        :value="old('contact_person', $profile?->contact_person)" placeholder="Contact person" />
    <x-input-field name="business_phone" label="Business phone" labelClass="font-medium"
        :value="old('business_phone', $profile?->business_phone)" placeholder="Business phone" />
    <x-input-field name="business_email" type="email" label="Business email" labelClass="font-medium"
        :value="old('business_email', $profile?->business_email)" placeholder="Business email" />
    <div class="md:col-span-2">
        <x-input-field name="business_address" label="Business address" labelClass="font-medium"
            :value="old('business_address', $profile?->business_address)" placeholder="Street address" />
    </div>
    <div class="md:col-span-2">
        <x-city-selector label="City" :value="old('city_id', $profile?->city_id)" />
    </div>
    <div class="md:col-span-2">
        <label for="description" class="theme-label font-medium">Description</label>
        <textarea name="description" id="description" rows="5" placeholder="Tell us about your dealership"
            class="theme-textarea">{{ old('description', $profile?->description) }}</textarea>
        @error('description')
            <span class="text-red-400 text-sm">{{ $message }}</span>
        @enderror
    </div>
</div>