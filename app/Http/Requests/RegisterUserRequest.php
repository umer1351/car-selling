<?php

namespace App\Http\Requests;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $dealerSelected = $this->input('account_type') === UserRole::Dealer->value;

        return [
            'account_type' => ['required', Rule::in([UserRole::Customer->value, UserRole::Dealer->value])],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'numeric'],
            'password' => ['required', 'string'],
            'confirmPassword' => ['same:password'],
            'business_name' => [Rule::requiredIf($dealerSelected), 'nullable', 'string', 'max:255'],
            'contact_person' => [Rule::requiredIf($dealerSelected), 'nullable', 'string', 'max:255'],
            'business_phone' => [Rule::requiredIf($dealerSelected), 'nullable', 'string', 'max:45'],
            'business_email' => [Rule::requiredIf($dealerSelected), 'nullable', 'email', 'max:255'],
            'business_address' => [Rule::requiredIf($dealerSelected), 'nullable', 'string', 'max:255'],
            'city_id' => ['nullable', 'exists:cities,id'],
            'description' => ['nullable', 'string', 'max:5000'],
        ];
    }

    public function resolvedRole(): UserRole
    {
        $submitted = $this->input('account_type');

        return match ($submitted) {
            UserRole::Dealer->value => UserRole::Dealer,
            default => UserRole::Customer,
        };
    }
}