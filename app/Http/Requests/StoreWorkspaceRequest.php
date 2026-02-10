<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreWorkspaceRequest extends FormRequest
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
        $workspaceId = $this->route('id');
        return [
           'name' => 'required|string|min:3|max:50|unique:workspaces,name',
           'description' => 'nullable|string|max:250',
           'company_email' => 'required|email|unique:workspaces,company_email'. $workspaceId,
           'status' => 'nullable|in:active,inactive',
        ];
    }
    public function messages(): array
    {
        return [

            'name.required' => 'Workspace name is required',
            'name.min' => 'Workspace name must be at least 3 characters',
            'name.unique' => 'Workspace name already exists',


            'description.string' => 'Description must be a text value',
            'description.max' => 'Description cannot exceed 250 characters',


            'company_email.required' => 'Company email is required',
            'company_email.email' => 'Please enter a valid company email',
            'company_email.unique' => 'Company email already exists',


            'status.in' => 'Status must be either active or inactive',
        ];
    }
}





