@props([
    'myAccountData' => [],
])
<div class="hidden md:flex z-10">
    <ul class="flex items-center space-x-4">
        {{-- add new car --}}
        <li><a href="{{ route('about') }}" class="text-sm text-content-secondary hover:text-accent">About</a></li>
        <li><a href="{{ route('services') }}" class="text-sm text-content-secondary hover:text-accent">Services</a></li>
        <li><a href="{{ route('contact') }}" class="text-sm text-content-secondary hover:text-accent">Contact</a></li>
        <li>
            <a href="{{ route('car.create') }}">
                <x-button title="Add new car"
                    customClass="btn-outline-accent rounded-full py-3 px-6 transition-transform transform hover:scale-110">
                    <x-slot:leftIcon>
                        <svg data-lucide="circle-plus" class="w-6 h-6"></svg>
                    </x-slot:leftIcon>
                </x-button>
            </a>
        </li>
        <li>
            {{-- dropdown my account --}}
            <x-dropdown>
                My account
                <svg data-lucide="chevron-down" class="w-6 h-6"></svg>
                <x-slot:dropdownContent>
                    <ul class="py-2 text-sm text-content-primary" aria-labelledby="dropdownDefaultButton">
                        @foreach ($myAccountData as $item => $value)
                            <li>
                                <a href="{{ route($value) }}"
                                    class="block px-4 py-2 hover:bg-surface-elevated hover:text-accent transition-colors">{{ $item }}</a>
                            </li>
                        @endforeach
                    </ul>
                </x-slot:dropdownContent>
            </x-dropdown>
        </li>
        @guest
            <li>
                <a href="{{ route('register') }}">
                    <x-button title="Register"
                        class="duration-500 rounded-full w-full py-4 px-7 flex gap-2 items-center transition-transform transform hover:scale-110">
                        <x-slot:leftIcon>
                            <svg data-lucide="user-plus" class="w-5 h-5"></svg>
                        </x-slot:leftIcon>
                    </x-button>
                </a>
            </li>
            <li>
                <a href="{{ route('login') }}">
                    <x-button title="Login"
                        customClass="bg-transparent border border-surface-border text-content-primary duration-300 flex gap-2 items-center rounded-full py-3 px-6 hover:border-accent hover:text-accent group">
                        <x-slot:leftIcon>
                            <svg data-lucide="log-out"
                                class="w-5 h-5 transition-transform duration-500 group-hover:rotate-[360deg] transform"></svg>
                        </x-slot:leftIcon>
                    </x-button>
                </a>
            </li>
        @endguest
        @auth
        <li>
            <x-dropdown id="userDropdown" :default="false">
                <x-button :title="Illuminate\Support\Str::limit(ucwords(\Illuminate\Support\Facades\Auth::user()->name), 20, '...')"
                        class="rounded-full w-full py-3 px-6 flex gap-2 items-center btn-primary !w-auto">
                        <x-slot:leftIcon>
                            <svg data-lucide="user-circle" class="w-5 h-5"></svg>
                        </x-slot:leftIcon>
                        <x-slot:rightIcon>
                            <svg data-lucide="chevron-down" class="w-6 h-6"></svg>
                        </x-slot:rightIcon>
                </x-button>
                <x-slot:dropdownContent>
                    <p class="text-sm px-4 py-2 truncate text-content-secondary">{{Str::ucfirst(\Illuminate\Support\Facades\Auth::user()->email)}}</p>
                    <hr class="border-surface-border">
                    <ul class="py-2 text-sm text-content-primary" aria-labelledby="dropdownDefaultButton">
                            <li>
                                <button type="button"
                                    class="flex px-4 py-2 justify-start gap-1 hover:bg-surface-elevated hover:text-accent w-full items-center transition-colors">
                                    <svg data-lucide="circle-user" class="w-4 h-4"></svg>
                                    Profile</button>
                            </li>
                            <li>
                                <button type="button"
                                    class="flex px-4 py-2 justify-start gap-1 hover:bg-surface-elevated hover:text-accent w-full items-center transition-colors">
                                    <svg data-lucide="settings" class="w-4 h-4"></svg>
                                    Settings</button>
                            </li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="flex px-4 py-2 justify-start gap-1 hover:bg-surface-elevated hover:text-accent w-full items-center transition-colors">
                                        <svg data-lucide="log-out" class="w-4 h-4"></svg>
                                        Logout</button>
                                </form>
                            </li>
                    </ul>
                </x-slot:dropdownContent>
            </x-dropdown>
        </li>
        @endauth
    </ul>
</div>