<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTeamRequest extends FormRequest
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
        $teamId = $this->route('id');
        return [
            'name' => 'required|string|min:3|max:250|unique:teams,name,' . $teamId,
            'description' => 'nullable|string|max:250',
            'status' => 'nullable|in:active,inactive',
        ];

    }

    public function messages(): array
    {
        return [
            'name.required' => 'Team name is required',
            'name.unique' => 'Team name already exists',
            'name.min' => 'Team name must be at least 3 characters',
            'name.max' => 'Team name must not exceed 255 characters',

            'description.string' => 'Description must be a valid string',
            'description.max' => 'Description must not exceed 500 characters',

            'status.in' => 'Status must be either active or inactive',
        ];
    }
}

