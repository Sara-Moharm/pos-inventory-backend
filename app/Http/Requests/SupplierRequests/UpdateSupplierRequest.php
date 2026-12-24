<?php

namespace App\Http\Requests\SupplierRequests;

use App\Models\Supplier;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSupplierRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can(
            'update',
            $this->route('supplier')
        );
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $supplier = $this->route('supplier');

        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],

            'supplier_type' => [
                'sometimes',
                'required',
                Rule::in(['company', 'individual']),
            ],

            'phone_number' => [
                'sometimes',
                'required',
                'string',
                'max:20',
                Rule::unique('suppliers', 'phone_number')
                    ->ignore($supplier->id),
            ],

            'email' => [
                'sometimes',
                'nullable',
                'email',
                'max:255',
            ],

            'tax_number' => [
                'sometimes',
                'nullable',
                'string',
                'max:255',
                Rule::unique('suppliers', 'tax_number')
                    ->ignore($supplier->id),
            ],

            // Address
            'governorate' => ['sometimes', 'required', 'string', 'max:255'],
            'city' => ['sometimes', 'required', 'string', 'max:255'],
            'area' => ['sometimes', 'required', 'string', 'max:255'],
            'street' => ['sometimes', 'required', 'string', 'max:255'],

            'building_number' => ['sometimes', 'nullable', 'string', 'max:50'],
            'floor_number' => ['sometimes', 'nullable', 'string', 'max:50'],
            'landmark' => ['sometimes', 'nullable', 'string', 'max:255'],
        ];
    }
}
