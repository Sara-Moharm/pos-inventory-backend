<?php

namespace App\Http\Requests\subcategoryRequests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class SubcategoryIndexRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('viewAny', Subcategory::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Search by subcategory name or description.
            'search' => ['nullable', 'string', 'max:255'],

            // Filter subcategories by their main category.
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],

            // Filter by activation status.
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
