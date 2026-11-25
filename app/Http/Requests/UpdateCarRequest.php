<?php

namespace App\Http\Requests;

use App\Models\Car;
use App\Services\CarImageService;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCarRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Car $car */
        $car = $this->route('car');

        return $this->user()?->can('edit', $car) ?? false;
    }

    public function rules(): array
    {
        /** @var Car $car */
        $car = $this->route('car');

        return array_merge($this->carFieldRules(), CarImageService::updateImageRules($car));
    }

    /**
     * @return array<string, mixed>
     */
    private function carFieldRules(): array
    {
        return [
            'maker_id' => ['required'],
            'model_id' => ['required'],
            'year' => ['required'],
            'car_type_id' => ['required'],
            'price' => ['required'],
            'vin' => ['required'],
            'mileage' => ['required'],
            'fuel_type_id' => ['required'],
            'state_id' => ['required'],
            'city_id' => ['required'],
            'address' => ['required'],
            'phone' => ['required'],
            'description' => ['nullable', 'string'],
        ];
    }
}