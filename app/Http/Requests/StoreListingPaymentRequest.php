<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

class StoreListingPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $listing = $this->route('carListing');

        return $this->user()->can('submitPayment', $listing);
    }

    public function rules(): array
    {
        return [
            'advertisement_package_id' => [
                'required',
                'integer',
                Rule::exists('advertisement_packages', 'id')->where('is_active', true),
            ],
            'transaction_reference' => ['required', 'string', 'min:3', 'max:100'],
            'proof' => [
                'required',
                File::types(['jpg', 'jpeg', 'png', 'pdf'])
                    ->max(5 * 1024),
            ],
        ];
    }
}