<?php

namespace App\Http\Requests\SubcategoryRequests;

use App\Models\Subcategory;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSubcategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can(
            'update',
            $this->route('subcategory')
        );
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $subcategory = $this->route('subcategory');

        // Use the new category_id if provided; otherwise use the current one.
        $categoryId = $this->input(
            'category_id',
            $subcategory->category_id
        );

        return [
            'category_id' => [
                'sometimes',
                'required',
                'integer',
                'exists:categories,id',
            ],

            // Ignore the current subcategory when checking uniqueness.
            'name' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('subcategories', 'name')
                    ->where(function ($query) use ($categoryId) {
                        return $query->where('category_id', $categoryId);
                    })
                    ->ignore($subcategory->id),
            ],

            'description' => [
                'sometimes',
                'nullable',
                'string',
                'max:1000',
            ],
        ];
    }
}
