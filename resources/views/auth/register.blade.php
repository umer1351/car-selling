<x-base-layout title="Register" bodyClass="bg-surface-primary min-h-screen">
    <x-auth-layout title="Getting Started with Us" max-width="max-w-2xl">
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="space-y-6">
                <x-account-type-selector />
                <x-input-field name="name" placeholder="Enter name" :value="old('name')" label="Name" labelClass="font-medium" />
                <x-input-field name="email" placeholder="Enter email" :value="old('email')" label="Email" labelClass="font-medium" />
                <x-input-field name="phone" placeholder="Phone (optional)" :value="old('phone')" label="Phone" labelClass="font-medium" />
                <x-input-field name="password" type="password" placeholder="Enter password" label="Password"
                    labelClass="font-medium" />
                <x-input-field name="confirmPassword" type="password" placeholder="Confirm password"
                    label="Confirm Password" labelClass="font-medium" />
                <x-check-term />
            </div>
            <div class="!mt-8">
                <x-button type="submit" title="Create an account" />
            </div>
        </form>
        <p class="text-content-secondary text-sm mt-6 text-center">Already have an account?
            <a href="{{ route('login') }}" class="theme-link ml-1">
                Login here
            </a>
        </p>
    </x-auth-layout>
</x-base-layout>