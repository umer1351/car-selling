@php
    $myAccountData = [
        'Marketplace' => 'marketplace.index',
        'My Cars' => 'car.index',
        'My Listings' => 'listings.index',
        'My Favourites Cars' => 'car.watchlist',
    ];

    if (auth()->check()) {
        $user = auth()->user();

        if ($user->isCustomer()) {
            $myAccountData['Dashboard'] = 'customer.dashboard';
        }

        if ($user->isCustomer() && ! $user->dealerProfile()->exists()) {
            $myAccountData['Apply as dealer'] = 'dealer.profile.create';
        }

        if ($user->dealerProfile()->exists()) {
            $myAccountData['Dealer profile'] = 'dealer.profile.show';
        }

        if ($user->isDealer()) {
            $myAccountData['Dealer dashboard'] = 'dealer.dashboard';
        }

        if ($user->isApprovedDealer()) {
            $myAccountData['Bidding marketplace'] = 'dealer.bidding.index';
            $myAccountData['My bids'] = 'dealer.bidding.my-bids';
            $myAccountData['Advertisement offers'] = 'dealer.advertisement-offers.index';
            $myAccountData['My ad offers'] = 'dealer.advertisement-offers.my-offers';
            $myAccountData['Dealer portal'] = 'dealer.portal.index';
        }

        if ($user->isAdmin()) {
            $myAccountData['Admin dashboard'] = 'admin.dashboard';
            $myAccountData['Manage dealers'] = 'admin.dealers.index';
            $myAccountData['Pending payments'] = 'admin.payments.index';
            $myAccountData['Ad packages'] = 'admin.packages.index';
            $myAccountData['Bank accounts'] = 'admin.bank-accounts.index';
        }
    }
@endphp
<nav class="md:flex-wrap bg-surface-secondary border-b border-surface-border p-6 text-content-primary">
    <div class="max-w-screen-2xl mx-auto flex items-center justify-between">
        <div class="flex items-center flex-shrink-0">
            <a href="/" class="inline-flex items-center shrink-0 transition-opacity duration-300 hover:opacity-90" aria-label="Harry's Auto Hub home">
                <x-brand-logo class="h-12 sm:h-14 w-auto max-w-[11rem] sm:max-w-[12.5rem] object-contain object-left" />
            </a>
        </div>
        <x-layouts.menu :$myAccountData/>
        <x-layouts.mobile-menu :$myAccountData/>
    </div>
</nav>