<x-app-layout title="Services">
    <div class="theme-section px-4 xl:px-12 py-10">
        <div class="max-w-4xl mx-auto space-y-8">
            <header class="space-y-3">
                <p class="text-accent text-sm font-semibold tracking-wide uppercase">Harry's Auto Hub</p>
                <h1 class="text-4xl font-extrabold text-content-primary">Services</h1>
                <p class="text-content-secondary text-lg">
                    Customers sell and buy through Harry's. Dealers bid on customer cars and pay to advertise their own.
                </p>
            </header>

            <div class="grid gap-6 md:grid-cols-2">
                <section class="theme-card p-6 space-y-3">
                    <h2 class="text-xl font-bold text-content-primary">Buy through Harry's</h2>
                    <p class="text-content-secondary">
                        Browse end-user cars and dealer advertisements. Contact Harry's Auto Hub to purchase. Dealer contact details are not shown.
                    </p>
                    <a href="{{ route('marketplace.index') }}" class="inline-block text-accent hover:underline">Browse the marketplace</a>
                </section>
                <section class="theme-card p-6 space-y-3">
                    <h2 class="text-xl font-bold text-content-primary">Sell your car</h2>
                    <p class="text-content-secondary">
                        Customers upload the car and at least one photo. Approved dealers can bid. Your personal details stay hidden from dealers.
                    </p>
                    <a href="{{ route('car.create') }}" class="inline-block text-accent hover:underline">Add a car</a>
                </section>
                <section class="theme-card p-6 space-y-3">
                    <h2 class="text-xl font-bold text-content-primary">Dealer bidding</h2>
                    <p class="text-content-secondary">
                        Approved dealers see end-user cars only. They bid, then message Harry's so we can contact them and close the deal.
                    </p>
                    <a href="{{ route('register') }}" class="inline-block text-accent hover:underline">Join as a dealer</a>
                </section>
                <section class="theme-card p-6 space-y-3">
                    <h2 class="text-xl font-bold text-content-primary">Dealer advertisements</h2>
                    <p class="text-content-secondary">
                        Dealers pay by receipt upload: 5 cars for 500 AED, 10 cars for 1000 AED, or 15 cars for 1300 AED. These cars are advertisements only. No bidding.
                    </p>
                    <a href="{{ route('marketplace.index', ['type' => 'advertisement']) }}" class="inline-block text-accent hover:underline">View advertisements</a>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
