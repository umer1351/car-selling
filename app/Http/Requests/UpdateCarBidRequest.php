<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCarBidRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var \App\Models\CarBid|null $bid */
        $bid = $this->route('carBid');

        return $bid !== null && $this->user()?->can('update', $bid) === true;
    }

    public function rules(): array
    {
        return [
            'amount' => ['required', 'integer', 'min:1'],
            'message' => ['nullable', 'string', 'max:2000'],
        ];
    }
}