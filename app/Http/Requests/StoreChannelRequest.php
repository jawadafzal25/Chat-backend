<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreChannelRequest extends FormRequest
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
         $channelId = $this->route('id');
        return [
            'name'=> 'required|string|min:3|max:250|unique:channels,name,'.$channelId,
            'description'=> 'nullable|string|max:250',
            'type' => 'nullable|in:public,private',
            'status' => 'nullable|in:active,inactive',
        ];
    }
    public function messages(): array
    {
        return [
            'name.required' => 'Channel name is required',
            'name.unique' => 'Channel name already exists',
            'name.min' => 'Channel name must be at least 3 characters',
            'name.max' => 'Channel name must not exceed 255 characters',

            'description.string' => 'Description must be a valid string',
            'description.max' => 'Description must not exceed 500 characters',

            'type.in' => 'Type must be either public or private',
            'status.in' => 'Status must be either active or inactive',
        ];
}

}
