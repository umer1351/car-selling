@props(['name'=>'','totalCars'=>''])
<div class="flex items-center space-x-4 w-full py-4">
    <img src="{{ asset('assets/images/profile.png') }}" alt="Profile" class="w-12 h-12 rounded-full border border-surface-border">
    <div class="flex flex-col">
        <p class="font-semibold text-content-primary">{{$name}}</p>
        <p class="text-sm text-content-secondary">Total Cars: {{$totalCars}}</p>
    </div>
</div>