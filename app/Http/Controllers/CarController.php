<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCarRequest;
use App\Http\Requests\UpdateCarRequest;
use App\Mail\CarPosted;
use App\Models\Car;
use App\Models\User;
use App\Services\CarImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class CarController extends Controller
{
    public function __construct(
        private readonly CarImageService $carImageService,
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cars = User::find(id: Auth::id())
            ->cars()
            ->with(['primaryImage', 'maker', 'model'])
            ->orderBy('created_at', 'desc')
            ->paginate(5);

        return view('car.index', compact('cars'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('car.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCarRequest $request)
    {
        $carAtrributes = $request->safe()->except([
            'images', 'primary_new_index', 'state_id',
        ]);

        $car = Auth::user()->cars()->create([
            ...$carAtrributes,
            'description' => $request->input('description'),
            'published_at' => null,
        ]);
        $car->features()->create();

        $this->carImageService->attachOnCreate(
            $car,
            $request->file('images'),
            $request->filled('primary_new_index') ? (int) $request->input('primary_new_index') : null,
        );

        Mail::to($car->owner->email)->queue(new CarPosted($car));

        return redirect(route('car.index'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Car $car)
    {
        $car->load(['images', 'primaryImage', 'maker', 'model', 'city', 'owner', 'features', 'carType', 'fuelType']);

        return view('car.show', [
            'car' => $car,
            'favorite' => true,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Car $car)
    {
        $car->load(['images' => fn ($q) => $q->orderBy('position')]);

        return view('car.edit', compact('car'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCarRequest $request, Car $car)
    {
        $car->update($request->safe()->except([
            'images', 'remove_images', 'primary_image_id', 'primary_new_index', 'state_id',
        ]));

        $this->carImageService->syncOnUpdate(
            $car,
            $request->file('images'),
            $request->input('remove_images'),
            $request->filled('primary_image_id') ? (int) $request->input('primary_image_id') : null,
            $request->filled('primary_new_index') ? (int) $request->input('primary_new_index') : null,
        );

        return redirect(route('car.index'));
    }

    public function search(Request $request)
    {
        $orderBy = [
            (object) [
                'id' => 'price',
                'name' => 'Price',
            ],
            (object) [
                'id' => 'year',
                'name' => 'year',
            ],
        ];
        $query = Car::where('published_at', '<', now());
        $query->with('owner', 'primaryImage', 'model', 'city', 'maker', 'carType', 'fuelType');

        // maker
        $query->when(request('maker_id'), function ($query) {
            $query->where('maker_id', request('maker_id'));
        });

        // model
        $query->when(request('model_id'), function ($query) {
            $query->where('model_id', request('model_id'));
        });

        // car type
        $query->when(request('car_type_id'), function ($query) {
            $query->where('car_type_id', request('car_type_id'));
        });

        // fuel type
        $query->when(request('fuel_type_id'), function ($query) {
            $query->where('fuel_type_id', request('fuel_type_id'));
        });

        // state
        $query->when(request('state_id'), function ($query) {
            $query->where('state_id', request('state_id'));
        });

        // city
        $query->when(request('city_id'), function ($query) {
            $query->where('city_id', request('city_id'));
        });

        // year
        $query->when(request('yearFrom') && request('yearTo'), function ($query) {
            $query->whereBetween('year', [request('yearFrom'), request('yearTo')]);
        });

        // price
        $query->when(request('priceFrom') && request('priceTo'), function ($query) {
            $query->whereBetween('price', [request('priceFrom'), request('priceTo')]);
        });

        $query->when(request('orderBy'), function ($query) {
            $query->orderBy(request('orderBy'), 'desc');
        }, function ($query) {
            $query->orderBy('published_at', 'desc');
        });

        // search by input
        $query->when(request('search'), function ($query) {
            $search = request('search');
            $query->where('description', 'like', "%{$search}%")
                ->orWhere('vin', 'like', "%{$search}%")
                ->orWhere('mileage', 'like', "%{$search}%")
                ->orWhere('address', 'like', "%{$search}%");
            $query->orWhere(function ($query) use ($search) {
                $query->whereHas('model', function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%");
                })
                    ->orWhereHas('maker', function ($query) use ($search) {
                        $query->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('carType', function ($query) use ($search) {
                        $query->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('fuelType', function ($query) use ($search) {
                        $query->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('city', function ($query) use ($search) {
                        $query->where('name', 'like', "%{$search}%");
                    });
            });
        });

        $cars = $query->paginate(12);

        return view('car.search', compact('cars', 'orderBy'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Car $car)
    {
        $car->delete();

        return redirect()->route('car.index')->with('success', 'Car deleted successfully.');
    }

    public function watchlist()
    {
        $cars = Auth::user()
            ->favouriteCars()
            ->with('owner', 'primaryImage', 'model', 'city', 'maker', 'carType', 'fuelType')
            ->where('deleted_at', null)
            ->orderBy('published_at', 'desc')
            ->paginate(10);

        return view('car.watchlist', compact('cars'));
    }
}