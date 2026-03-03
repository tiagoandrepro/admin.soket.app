<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAppRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update apps');
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'enabled' => ['boolean'],
            'enable_client_messages' => ['boolean'],
            'enable_user_authentication' => ['boolean'],
            'max_connections' => ['nullable', 'integer'],
            'max_backend_events_per_sec' => ['nullable', 'integer'],
            'max_client_events_per_sec' => ['nullable', 'integer'],
            'max_read_req_per_sec' => ['nullable', 'integer'],
            'webhooks' => ['nullable', 'array'],
        ];
    }
}
