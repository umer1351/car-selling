<?php

namespace App\Http\Requests;

use App\Services\CarImageService;
use Illuminate\Foundation\Http\FormRequest;

class StoreCarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return array_merge($this->carFieldRules(), CarImageService::storeImageRules());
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