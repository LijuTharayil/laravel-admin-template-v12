<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->user()->id;

        return [
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'user_name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('users')->ignore($userId),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users')->ignore($userId),
            ],
            'mobile_number' => 'required|digits_between:8,15',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'user_type' => 'nullable|string|max:50',
        ];
    }
}
