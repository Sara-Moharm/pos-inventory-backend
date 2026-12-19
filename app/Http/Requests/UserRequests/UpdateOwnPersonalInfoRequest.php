<?php

namespace App\Http\Requests\UserRequests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateOwnPersonalInfoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = $this->user();
        return $user->can('updateOwnProfile', $user);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $user = $this->user();

        return [
            'first_name' => [
                'sometimes',
                'required',
                'string',
                'max:255'
            ],

            'last_name' => [
                'sometimes',
                'required',
                'string',
                'max:255'
            ],

            'phone_number' => [
                'sometimes',
                'nullable',
                'string',
                'max:20'
            ],

            'email' => $user->hasRole('owner')
                ? [
                    'sometimes',
                    'required',
                    'email',
                    'max:255',
                    Rule::unique('users', 'email')->ignore($user->id),
                ]
                : ['prohibited'],
        ];
    }
}
