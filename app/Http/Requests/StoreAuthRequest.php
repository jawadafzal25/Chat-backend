<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAuthRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        
        if ($this->is('api/register')) {
            return [
                'name'     => 'required|string|max:255',
                'email'    => 'required|email|unique:users,email',
                'password' => 'required|min:6',
                'role'     => 'required|in:user,admin',
            ];
        }

        if ($this->is('api/login')) {
            return [
                'email'    => 'required|email',
                'password' => 'required|string',
            ];
        }

        return [];
    }

    public function messages(): array
    {
        return [
            'name.required'     => 'Name is required',
            'email.required'    => 'Email is required',
            'email.email'       => 'Email must be valid',
            'email.unique'      => 'Email already exists',
            'password.required' => 'Password is required',
            'password.min'      => 'Password must be at least 6 characters',
            'role.required'     => 'Role is required',
            'role.in'           => 'Role must be user or admin',
        ];
    }
}
