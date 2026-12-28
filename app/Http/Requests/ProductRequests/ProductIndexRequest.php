<?php

namespace App\Http\Requests\ProductRequests;

use App\Models\Product;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class ProductIndexRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('viewAny', Product::class);;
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
            'subcategory_id' => ['nullable', 'integer', 'exists:subcategories,id'],
            'base_unit_id' => ['nullable', 'integer', 'exists:units,id'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
