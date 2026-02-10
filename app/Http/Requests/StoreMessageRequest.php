<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            
            'sender_id' => 'required|string',
            'type'      => 'required|in:private,channel',
            'content'   => 'required|string|max:2000',


            'receiver_id' => 'required_if:type,private|nullable|string',
            'channel_id'  => 'required_if:type,channel|nullable|string',

            'attachment'              => 'nullable|array',
            'attachment.file_id'      => 'nullable|string',
            'attachment.file_name'    => 'nullable|string',
            'attachment.mime_type'    => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'sender_id.required' => 'Sender ID is required',
            'type.required'      => 'Message type is required',
            'type.in'            => 'Type must be private or channel',
            'content.required'   => 'Message content is required',

            'receiver_id.required_if' => 'Receiver ID is required for private message',
            'channel_id.required_if'  => 'Channel ID is required for channel message',
        ];
    }
}
