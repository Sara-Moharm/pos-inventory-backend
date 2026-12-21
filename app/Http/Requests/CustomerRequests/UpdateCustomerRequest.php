<?php

namespace App\Http\Requests\CustomerRequests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCustomerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('customer'));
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
                'sometimes',
                'required',
                'string',
                'max:255'
            ],
            'last_name' => [
                'sometimes',
                'required',
                'string',
                'max:255'
            ],
            'phone_number' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('customers', 'phone_number')->ignore($this->route('customer')),
            ],

            'governorate' => [
                'sometimes',
                'required',
                'string',
                'max:255'
            ],
            'city' => [
                'sometimes',
                'required',
                'string',
                'max:255'
            ],
            'area' => [
                'sometimes',
                'required',
                'string',
                'max:255'
            ],
            'street' => [
                'sometimes',
                'required',
                'string',
                'max:255'
            ],

            'building_number' => [
                'sometimes',
                'nullable',
                'string',
                'max:255'
            ],
            'floor_number' => [
                'sometimes',
                'nullable',
                'string',
                'max:255'
            ],
            'apartment_number' => [
                'sometimes',
                'nullable',
                'string',
                'max:255'
            ],
            'landmark' => [
                'sometimes',
                'nullable',
                'string',
                'max:255'
            ],
        ];
    }
}
