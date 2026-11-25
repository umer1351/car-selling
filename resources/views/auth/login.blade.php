<x-base-layout title="Login" bodyClass="bg-surface-primary min-h-screen">
    <x-auth-layout title="Welcome Back!">
        @if (session('registration_message'))
            <div class="mb-6 p-4 text-sm rounded-lg border border-accent/30 bg-accent/10 text-content-primary" role="status">
                {{ session('registration_message') }}
            </div>
        @endif
        <form method="POST" action="{{route('login')}}">
            @csrf
            @error('auth')
                <div class="theme-alert-error" role="alert">
                    <span class="font-medium">Oops!</span> {{$message}}.
                </div>
            @enderror
            <div class="space-y-6">
                <x-input-field name="email" :value="old('email')" placeholder="Enter email" label="Email" labelClass="font-medium" />
                <x-input-field name="password" type="password" :value="old('password')" placeholder="Enter password" label="Password" labelClass="font-medium" />
                <x-check-term/>
            </div>
            <div class="!mt-8">
                <x-button type="submit" title="Login" />
            </div>
        </form>

        <p class="text-content-secondary text-sm mt-6 text-center">Don't have an account yet?
            <a href="{{route('register')}}" class="theme-link ml-1">
                Register here
            </a>
        </p>
    </x-auth-layout>
</x-base-layout>