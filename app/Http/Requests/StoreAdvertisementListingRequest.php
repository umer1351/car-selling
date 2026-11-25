<?php

namespace App\Http\Requests;

use App\Models\Car;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAdvertisementListingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->hasVerifiedEmail();
    }

    public function rules(): array
    {
        return [
            'car_id' => [
                'required',
                Rule::exists('cars', 'id')->where(fn ($q) => $q->where('user_id', $this->user()->id)),
            ],
            'allow_dealer_offers' => ['sometimes', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('allow_dealer_offers')) {
            $this->merge([
                'allow_dealer_offers' => filter_var($this->input('allow_dealer_offers'), FILTER_VALIDATE_BOOLEAN),
            ]);
        }
    }
}