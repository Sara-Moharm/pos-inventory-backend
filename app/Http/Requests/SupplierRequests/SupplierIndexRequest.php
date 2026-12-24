<?php

namespace App\Http\Requests\SupplierRequests;

use App\Models\Supplier;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class SupplierIndexRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('viewAny', Supplier::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
         return [
            'search' => ['nullable', 'string', 'max:255'],

            'supplier_type' => [
                'nullable',
                Rule::in(['company', 'individual']),
            ],

            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
