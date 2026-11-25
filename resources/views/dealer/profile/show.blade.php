@php
    $statusClass = match ($profile->verification_status->value) {
        'approved' => 'text-green-400 border-green-500/40 bg-green-950/30',
        'rejected' => 'text-red-400 border-red-500/40 bg-red-950/30',
        default => 'text-amber-300 border-amber-500/40 bg-amber-950/30',
    };
@endphp
<x-app-layout title="Dealer profile">
    <div class="p-4 xl:px-12 py-4 max-w-3xl mx-auto space-y-4">
        @if (session('success'))
            <p class="theme-card p-4 text-accent text-sm">{{ session('success') }}</p>
        @endif
        <article class="theme-card p-6 space-y-4">
            <header class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h1 class="text-2xl font-bold text-content-primary">{{ $profile->business_name }}</h1>
                    <p class="text-content-secondary text-sm">{{ $profile->contact_person }}</p>
                </div>
                <span class="theme-badge border {{ $statusClass }} capitalize">
                    {{ $profile->verification_status->label() }}
                </span>
            </header>
            <dl class="grid gap-3 text-sm">
                <div class="flex justify-between gap-4">
                    <dt class="text-content-secondary">Business email</dt>
                    <dd class="text-content-primary">{{ $profile->business_email }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-content-secondary">Business phone</dt>
                    <dd class="text-content-primary">{{ $profile->business_phone }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-content-secondary">Address</dt>
                    <dd class="text-content-primary text-right">{{ $profile->business_address }}</dd>
                </div>
                @if ($profile->city)
                    <div class="flex justify-between gap-4">
                        <dt class="text-content-secondary">City</dt>
                        <dd class="text-content-primary">{{ $profile->city->name }}</dd>
                    </div>
                @endif
            </dl>
            @if ($profile->description)
                <section>
                    <p class="theme-label font-medium mb-2">Description</p>
                    <p class="text-content-secondary text-sm whitespace-pre-line">{{ $profile->description }}</p>
                </section>
            @endif
            <footer class="flex flex-wrap gap-3 pt-2">
                @can('update', $profile)
                    <a href="{{ route('dealer.profile.edit', $profile) }}" class="btn-primary inline-flex items-center justify-center px-6 py-3 rounded-md text-sm">Edit profile</a>
                @endcan
                @if (auth()->user()->isApprovedDealer())
                    <a href="{{ route('dealer.portal.index') }}" class="btn-outline-accent inline-flex items-center justify-center px-6 py-3 rounded-md text-sm">Dealer portal</a>
                @endif
            </footer>
        </article>
    </div>
</x-app-layout>