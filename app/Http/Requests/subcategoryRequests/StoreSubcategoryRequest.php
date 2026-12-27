<?php

namespace App\Http\Requests\SubCategoryRequests;

use App\Models\Subcategory;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class StoreSubcategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', Subcategory::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Every subcategory must belong to an existing category.
            'category_id' => [
                'required',
                'integer',
                'exists:categories,id',
            ],

            // Subcategory names must be unique within the same category.
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('subcategories', 'name')
                    ->where(function ($query) {
                        return $query->where(
                            'category_id',
                            $this->input('category_id')
                        );
                    }),
            ],

            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ];
    }
}
