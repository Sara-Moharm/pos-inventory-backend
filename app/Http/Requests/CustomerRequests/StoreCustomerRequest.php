<?php

namespace App\Http\Requests\CustomerRequests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCustomerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', Customer::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'first_name' => [
                'required',
                'string',
                'max:255'
            ],
            'last_name' => [
                'required',
                'string',
                'max:255'
            ],
            'phone_number' => [
                'required',
                'string',
                'max:255',
                'unique:customers,phone_number'
            ],
            'governorate' => [
                'required',
                'string',
                'max:255'
            ],
            'city' => [
                'required',
                'string',
                'max:255'
            ],
            'area' => [
                'required',
                'string',
                'max:255'
            ],
            'street' => [
                'required',
                'string',
                'max:255'
            ],
            'building_number' => [
                'nullable',
                'string',
                'max:255'
            ],
            'floor_number' => [
                'nullable',
                'string',
                'max:255'
            ],
            'apartment_number' => [
                'nullable',
                'string',
                'max:255'
            ],
            'landmark' => [
                'nullable',
                'string',
                'max:255'
            ],
        ];
    }
}
