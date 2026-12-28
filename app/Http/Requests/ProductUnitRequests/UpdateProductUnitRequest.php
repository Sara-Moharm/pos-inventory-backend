<?php

namespace App\Http\Requests\ProductUnitRequests;

use App\Models\ProductUnit;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProductUnitRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can(
            'update',
            $this->route('productUnit')
        );
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'conversion_factor' => [
                'required',
                'numeric',
                'gt:0',
                'decimal:0,4',
            ],
        ];
    }
}
