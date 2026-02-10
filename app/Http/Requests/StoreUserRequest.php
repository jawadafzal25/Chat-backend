<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
    $userId = $this->route('id');

        return [
            'name' => 'required|string|min:3|max:25',
            'email' => 'required|email|unique:users,email,' . $userId,
            'password' => 'required|string|min:6',
            'role' => 'nullable|in:user,admin',
            'status' => 'nullable|in:active,inactive',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Name is required',
            'name.min' => 'Name must be at least 3 characters',
            'name.max' => 'Name must not exceed 25 characters',

            'email.required' => 'Email is required',
            'email.email' => 'Email must be valid',
            'email.unique' => 'Email already exists',

            'password.required' => 'Password is required',
            'password.min' => 'Password must be at least 6 characters',

            'role.in' => 'Role must be either user or admin',
            'status.in' => 'Status must be either active or inactive',
        ];
    }
}
