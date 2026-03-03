<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNodeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update nodes');
    }

    public function rules(): array
    {
        return [
            'cluster_id' => ['required', 'exists:clusters,id'],
            'base_url' => ['required', 'url', 'max:255'],
            'tags' => ['nullable', 'string', 'max:255'],
        ];
    }
}