@php
    use App\Enums\UserRole;
    $selected = old('account_type', UserRole::Customer->value);
@endphp
<fieldset class="space-y-3">
    <legend class="theme-label font-medium">Account type</legend>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <label class="relative cursor-pointer block">
            <input type="radio" name="account_type" value="{{ UserRole::Customer->value }}" class="peer sr-only"
                @checked($selected === UserRole::Customer->value) data-account-type>
            <span class="flex flex-col h-full gap-2 p-4 rounded-lg border border-surface-border bg-surface-elevated peer-checked:border-accent peer-checked:ring-2 peer-checked:ring-accent/40 transition-colors">
                <span class="font-semibold text-content-primary">Customer</span>
                <span class="text-xs text-content-secondary leading-relaxed">List cars, run bidding or paid ads, and manage your marketplace activity as a private seller.</span>
            </span>
        </label>
        <label class="relative cursor-pointer block">
            <input type="radio" name="account_type" value="{{ UserRole::Dealer->value }}" class="peer sr-only"
                @checked($selected === UserRole::Dealer->value) data-account-type>
            <span class="flex flex-col h-full gap-2 p-4 rounded-lg border border-surface-border bg-surface-elevated peer-checked:border-accent peer-checked:ring-2 peer-checked:ring-accent/40 transition-colors">
                <span class="font-semibold text-content-primary">Dealer</span>
                <span class="text-xs text-content-secondary leading-relaxed">Apply as a dealership to bid and offer on customer listings after admin verification.</span>
            </span>
        </label>
    </div>
    @error('account_type')
        <span class="text-red-500 text-sm">{{ $message }}</span>
    @enderror
</fieldset>
<div id="dealer-registration-fields" class="space-y-4 {{ $selected === UserRole::Dealer->value ? '' : 'hidden' }}">
    <x-form-section title="Business details">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-input-field name="business_name" label="Business name" labelClass="font-medium"
                :value="old('business_name')" placeholder="Legal or trading name" />
            <x-input-field name="contact_person" label="Contact person" labelClass="font-medium"
                :value="old('contact_person')" placeholder="Primary contact" />
            <x-input-field name="business_phone" label="Business phone" labelClass="font-medium"
                :value="old('business_phone')" placeholder="Business phone" />
            <x-input-field name="business_email" type="email" label="Business email" labelClass="font-medium"
                :value="old('business_email')" placeholder="Business email" />
        </div>
        <x-input-field name="business_address" label="Business address" labelClass="font-medium"
            :value="old('business_address')" placeholder="Street address" />
        <x-city-selector label="City" :value="old('city_id')" />
        <div>
            <label for="registration_description" class="theme-label font-medium">About your dealership</label>
            <textarea name="description" id="registration_description" rows="3" class="theme-textarea"
                placeholder="Optional short description">{{ old('description') }}</textarea>
        </div>
    </x-form-section>
</div>
<script>
    (function () {
        const dealerPanel = document.getElementById('dealer-registration-fields');
        const dealerValue = @js(UserRole::Dealer->value);
        document.querySelectorAll('[data-account-type]').forEach((input) => {
            input.addEventListener('change', () => {
                if (!dealerPanel) return;
                dealerPanel.classList.toggle('hidden', input.value !== dealerValue || !input.checked);
            });
        });
    })();
</script>