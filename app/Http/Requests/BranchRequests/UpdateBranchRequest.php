<?php

namespace App\Http\Requests\BranchRequests;

use App\Models\Branch;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateBranchRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('branch'));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $branch = $this->route('branch');
        return [
           'name' => ['sometimes', 'required', 'string', 'max:255'],

            'code' => [
                'sometimes',
                'required',
                'string',
                'max:50',
                Rule::unique('branches', 'code')->ignore($branch),
            ],

            'governorate' => ['sometimes', 'required', 'string', 'max:255'],
            'city' => ['sometimes', 'required', 'string', 'max:255'],
            'area' => ['sometimes', 'required', 'string', 'max:255'],
            'street' => ['sometimes', 'required', 'string', 'max:255'],

            'building_number' => ['sometimes', 'nullable', 'string', 'max:50'],
            'floor_number' => ['sometimes', 'nullable', 'string', 'max:50'],
            'landmark' => ['sometimes', 'nullable', 'string', 'max:255'],

            'phone_number' => ['sometimes', 'nullable', 'string', 'max:20'],
        ];
    }
}
