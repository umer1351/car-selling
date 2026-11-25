<x-app-layout title="Edit offer">
    <x-form-page title="Update pending offer">
        <p class="text-content-secondary text-sm">{{ $offer->listing->car->year }} {{ $offer->listing->car->maker->name }} {{ $offer->listing->car->model->name }}</p>
        <form method="POST" action="{{ route('dealer.advertisement-offers.offers.update', $offer) }}" class="space-y-4">
            @csrf
            @method('PUT')
            <x-input-field name="amount" type="number" label="Offer amount (PKR)" labelClass="font-medium" :value="old('amount', $offer->amount)" />
            <div>
                <label for="message" class="theme-label">Message</label>
                <textarea name="message" id="message" rows="5" class="theme-textarea">{{ old('message', $offer->message) }}</textarea>
            </div>
            <x-form-actions>
                <x-button type="submit" title="Save offer" customClass="!w-auto px-8" />
                <a href="{{ route('dealer.advertisement-offers.my-offers') }}" class="btn-outline-accent inline-flex px-6 py-3 rounded-md text-sm">Cancel</a>
            </x-form-actions>
        </form>
    </x-form-page>
</x-app-layout>