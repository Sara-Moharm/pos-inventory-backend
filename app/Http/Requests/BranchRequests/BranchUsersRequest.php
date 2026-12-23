<?php

namespace App\Http\Requests\BranchRequests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class BranchUsersRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can(
            'view',
            $this->route('branch')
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
            'search' => ['nullable', 'string', 'max:255'],

            'role' => [
                'nullable',
                Rule::in(['manager', 'employee']),
            ],
        ];
    }
}
