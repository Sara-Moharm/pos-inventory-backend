<?php

namespace App\Http\Requests\UserRequests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;
use App\Models\User;

class UpdateUserPersonalInfoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $targetUser = $this->route('user');

        return $targetUser instanceof User
            && $this->user()->can('update', $targetUser);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $targetUser = $this->route('user');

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

            'email' => [
                'sometimes',
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($targetUser->id),
            ],
        ];
    }
}
