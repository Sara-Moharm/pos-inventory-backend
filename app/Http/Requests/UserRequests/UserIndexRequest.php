<?php

namespace App\Http\Requests\UserRequests;

use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UserIndexRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('viewAny', User::class);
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

            'branch_id' => [
                'nullable',
                'integer',
                'exists:branches,id',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],
        ];
    }
}
