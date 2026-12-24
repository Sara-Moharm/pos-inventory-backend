<?php

namespace App\Http\Requests\SupplierRequests;

use App\Models\Supplier;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class StoreSupplierRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', Supplier::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],

            'supplier_type' => [
                'required',
                Rule::in(['company', 'individual']),
            ],

            'phone_number' => [
                'required',
                'string',
                'max:20',
                'unique:suppliers,phone_number',
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'tax_number' => [
                'nullable',
                'string',
                'max:255',
                'unique:suppliers,tax_number',
            ],

            // Address
            'governorate' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'area' => ['required', 'string', 'max:255'],
            'street' => ['required', 'string', 'max:255'],

            'building_number' => ['nullable', 'string', 'max:50'],
            'floor_number' => ['nullable', 'string', 'max:50'],
            'landmark' => ['nullable', 'string', 'max:255'],
        ];
    }
}
