<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAdvertisementPackageRequest;
use App\Http\Requests\Admin\UpdateAdvertisementPackageRequest;
use App\Models\AdvertisementPackage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdvertisementPackageController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', AdvertisementPackage::class);

        $packages = AdvertisementPackage::query()->orderBy('price')->paginate(20);

        return view('admin.packages.index', compact('packages'));
    }

    public function create(): View
    {
        $this->authorize('create', AdvertisementPackage::class);

        return view('admin.packages.create');
    }

    public function store(StoreAdvertisementPackageRequest $request): RedirectResponse
    {
        AdvertisementPackage::query()->create([
            ...$request->safe()->except('is_active'),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.packages.index')->with('success', 'Package created.');
    }

    public function edit(AdvertisementPackage $advertisementPackage): View
    {
        $this->authorize('update', $advertisementPackage);

        return view('admin.packages.edit', ['package' => $advertisementPackage]);
    }

    public function update(UpdateAdvertisementPackageRequest $request, AdvertisementPackage $advertisementPackage): RedirectResponse
    {
        $advertisementPackage->update([
            ...$request->safe()->except('is_active'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.packages.index')->with('success', 'Package updated.');
    }
}