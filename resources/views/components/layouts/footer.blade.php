<footer class="bg-gradient-to-b from-surface-primary to-surface-secondary border-t border-surface-border py-12 px-4 xl:px-12">
    <div class="max-w-screen-2xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
        <div class="animate-fadeInUp duration-500">
            <h2 class="text-3xl font-bold mb-4 text-content-primary">About Us</h2>
            <p class="text-content-secondary">Harry's Auto Hub connects drivers and dealers across the UAE. Customers sell and buy through us. Dealers bid on end-user cars and advertise their own.</p>
        </div>
        <div class="animate-fadeInUp duration-700">
            <h2 class="text-3xl font-bold mb-4 text-content-primary">Quick Links</h2>
            <ul class="text-content-secondary space-y-1">
                <li class="hover:text-accent transition-colors duration-300"><a href="{{ route('home') }}">Home</a></li>
                <li class="hover:text-accent transition-colors duration-300"><a href="{{ route('about') }}">About</a></li>
                <li class="hover:text-accent transition-colors duration-300"><a href="{{ route('services') }}">Services</a></li>
                <li class="hover:text-accent transition-colors duration-300"><a href="{{ route('contact') }}">Contact</a></li>
                <li class="hover:text-accent transition-colors duration-300"><a href="{{ route('marketplace.index') }}">Marketplace</a></li>
            </ul>
        </div>
        <div class="animate-fadeInUp duration-900">
            <h2 class="text-3xl font-bold mb-4 text-content-primary">Contact Us</h2>
            <p class="text-content-secondary">Purchases, bids, and advertisements are handled by Harry's Auto Hub.</p>
            <p class="text-content-secondary">Email: <a href="mailto:{{ config('harrys.email') }}" class="hover:text-accent transition-colors duration-300">{{ config('harrys.email') }}</a></p>
            <p class="text-content-secondary">Phone: <a href="tel:{{ config('harrys.phone') }}" class="hover:text-accent transition-colors duration-300">{{ config('harrys.phone') }}</a></p>
        </div>
        <div class="animate-fadeInUp duration-1100">
            <h2 class="text-3xl font-bold mb-4 text-content-primary">Follow Us</h2>
            <ul class="text-content-secondary space-y-1">
                <li class="hover:text-accent transition-colors duration-300">
                    <a href="{{ config('harrys.instagram') }}" class="flex items-center gap-2" target="_blank" rel="noopener noreferrer"><svg data-lucide="instagram" class="w-6 h-6"></svg>
                        Harry's Auto Hub
                    </a>
                </li>
            </ul>
        </div>
    </div>
</footer>