<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDealerProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', \App\Models\DealerProfile::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'business_name' => ['required', 'string', 'max:255'],
            'contact_person' => ['required', 'string', 'max:255'],
            'business_phone' => ['required', 'string', 'max:45'],
            'business_email' => ['required', 'email', 'max:255'],
            'business_address' => ['required', 'string', 'max:255'],
            'city_id' => ['nullable', 'exists:cities,id'],
            'description' => ['nullable', 'string', 'max:5000'],
        ];
    }
}