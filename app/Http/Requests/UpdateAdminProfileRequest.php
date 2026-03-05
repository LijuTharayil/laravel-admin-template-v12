<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAdminProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $adminId = $this->user()->id;

        return [
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'user_name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('admins', 'user_name')->ignore($adminId),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('admins', 'email')->ignore($adminId),
            ],
            'mobile_number' => 'required|digits_between:8,15',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'admin_type' => 'nullable|string|max:50',
        ];
    }
}
