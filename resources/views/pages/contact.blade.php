<x-app-layout title="Contact">
    <div class="theme-section px-4 xl:px-12 py-10">
        <div class="max-w-4xl mx-auto space-y-8">
            <header class="space-y-3">
                <p class="text-accent text-sm font-semibold tracking-wide uppercase">Harry's Auto Hub</p>
                <h1 class="text-4xl font-extrabold text-content-primary">Contact us</h1>
                <p class="text-content-secondary text-lg">
                    Questions about a car, a bid, or a dealer advertisement go through Harry's Auto Hub.
                </p>
            </header>

            <section class="theme-card p-6 md:p-8 space-y-4">
                <h2 class="text-2xl font-bold text-content-primary">Reach Harry's</h2>
                <p class="text-content-secondary">
                    Email: <a href="mailto:{{ config('harrys.email') }}" class="text-accent hover:underline">{{ config('harrys.email') }}</a>
                </p>
                <p class="text-content-secondary">
                    Phone: <a href="tel:{{ config('harrys.phone') }}" class="text-accent hover:underline">{{ config('harrys.phone') }}</a>
                </p>
                <p class="text-content-secondary">
                    Instagram: <a href="{{ config('harrys.instagram') }}" class="text-accent hover:underline" target="_blank" rel="noopener noreferrer">harrysautohub</a>
                </p>
            </section>

            <div class="grid gap-6 md:grid-cols-2">
                <section class="theme-card p-6 space-y-3">
                    <h2 class="text-xl font-bold text-content-primary">Customers</h2>
                    <p class="text-content-secondary">
                        Help with posting a car, buying through Harry's, or an advertisement you are looking at.
                    </p>
                    <a href="{{ route('register') }}" class="inline-block text-accent hover:underline">Create a customer account</a>
                </section>
                <section class="theme-card p-6 space-y-3">
                    <h2 class="text-xl font-bold text-content-primary">Dealers</h2>
                    <p class="text-content-secondary">
                        Help with a dealer application, bidding on an end-user car, or paying for advertisement slots.
                    </p>
                    <a href="{{ route('register') }}" class="inline-block text-accent hover:underline">Register as a dealer</a>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
