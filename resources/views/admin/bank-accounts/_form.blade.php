<x-app-layout :title="$title">
    <x-form-page :title="$title">
        <form method="POST" action="{{ $action }}" class="space-y-6">
            @csrf
            @if ($method !== 'POST')
                @method($method)
            @endif
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="bank_name" class="theme-label">Bank name</label>
                    <input type="text" name="bank_name" id="bank_name" class="theme-input" value="{{ old('bank_name', $account->bank_name) }}" required>
                    @error('bank_name')<span class="text-red-400 text-sm">{{ $message }}</span>@enderror
                </div>
                <div>
                    <label for="account_title" class="theme-label">Account title</label>
                    <input type="text" name="account_title" id="account_title" class="theme-input" value="{{ old('account_title', $account->account_title) }}" required>
                    @error('account_title')<span class="text-red-400 text-sm">{{ $message }}</span>@enderror
                </div>
                <div class="md:col-span-2">
                    <label for="account_number" class="theme-label">Account / IBAN</label>
                    <input type="text" name="account_number" id="account_number" class="theme-input" value="{{ old('account_number', $account->account_number) }}" required>
                    @error('account_number')<span class="text-red-400 text-sm">{{ $message }}</span>@enderror
                </div>
            </div>
            <div>
                <label for="instructions" class="theme-label">Instructions</label>
                <textarea name="instructions" id="instructions" class="theme-textarea" rows="4">{{ old('instructions', $account->instructions) }}</textarea>
            </div>
            <div class="flex items-center gap-2">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" id="is_active" value="1" @checked(old('is_active', $account->is_active ?? true))>
                <label for="is_active" class="text-content-secondary text-sm">Active account</label>
            </div>
            <x-form-actions>
                <x-button type="submit" title="Save" customClass="!w-auto px-8" />
                <a href="{{ route('admin.bank-accounts.index') }}" class="btn-outline-accent inline-flex px-6 py-3 rounded-md text-sm">Cancel</a>
            </x-form-actions>
        </form>
    </x-form-page>
</x-app-layout>