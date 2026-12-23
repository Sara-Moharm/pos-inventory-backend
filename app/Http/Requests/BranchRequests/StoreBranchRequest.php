<?php

namespace App\Http\Requests\BranchRequests;

use App\Models\Branch;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class StoreBranchRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', Branch::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255'
            ],
            'code' => [
                'required',
                'string',
                'max:50',
                'unique:branches,code'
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
                'max:50'
            ],
            'floor_number' => [
                'nullable',
                'string',
                'max:50'
            ],
            'landmark' => [
                'nullable',
                'string',
                'max:255'
            ],
            'phone_number' => [
                'nullable',
                'string',
                'max:20'
            ],
        ];
    }
}
