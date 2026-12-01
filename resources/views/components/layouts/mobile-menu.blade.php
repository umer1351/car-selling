@props([
    'myAccountData' => [],
])
<div class="block md:hidden text-content-primary">
    <button type="button" class="p-1 hover:text-accent transition-colors" onclick="toggleMenu()" aria-label="Open menu">
        <svg data-lucide="align-justify" class="w-8 h-8"></svg>
    </button>
</div>
<div id="mobileMenu" class="duration-500 top-0 right-0 right-[-100%] fixed md:hidden h-screen bg-surface-card border-l border-surface-border z-50">
    <div class="flex flex-col w-full h-full items-center justify-center p-8 bg-surface-secondary">
        <div class="w-full flex justify-end">
            <button type="button" class="p-1 hover:text-accent" onclick="toggleMenu()" aria-label="Close menu">
                <svg data-lucide="x" class="w-8 h-8"></svg>
            </button>
        </div>
        <div class="h-full flex flex-col items-center justify-center">
            <ul class="flex flex-col items-center justify-between p-6 gap-3">
                <li><a href="{{ route('about') }}" class="text-content-primary hover:text-accent transition-colors">About</a></li>
                <li><a href="{{ route('services') }}" class="text-content-primary hover:text-accent transition-colors">Services</a></li>
                <li><a href="{{ route('contact') }}" class="text-content-primary hover:text-accent transition-colors">Contact</a></li>
                <li>
                    <a href="{{ route('car.create') }}" class="text-content-primary hover:text-accent transition-colors">Add new car</a>
                </li>
                <li>
                    <details class="group flex items-center flex-col">
                        <summary class="flex items-center cursor-pointer text-content-primary">
                            My account
                            <svg data-lucide="chevron-down"
                                class="w-4 h-4 transition-transform duration-500 group-open:rotate-180"></svg>
                        </summary>
                        <ul class="text-sm text-content-secondary mt-2">
                            @foreach ($myAccountData as $item => $value)
                                <li class="group-open:block hidden">
                                    <a href="{{ route($value) }}"
                                        class="hover:text-accent transition-colors">{{ $item }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </details>
                </li>
                @guest
                    <li>
                        <a href="{{ route('register') }}" class="text-content-primary hover:text-accent transition-colors">Register</a>
                    </li>
                    <li>
                        <a href="{{ route('login') }}" class="text-content-primary hover:text-accent transition-colors">Login</a>
                    </li>
                @endguest
                @auth
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-content-primary hover:text-accent transition-colors">Logout</button>
                        </form>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</div>
<script>
    let toggle = false;

    function toggleMenu() {
        const menu = document.getElementById('mobileMenu');
        document.body.classList.toggle('overflow-hidden');

        if (toggle) {
            menu.classList.remove('w-screen');
            menu.classList.add('right-[-100%]');
        } else {
            menu.classList.add('w-screen');
            menu.classList.remove('right-[-100%]');
        }
        toggle = !toggle;
    }
</script>