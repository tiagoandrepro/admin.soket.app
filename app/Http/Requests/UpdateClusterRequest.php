<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateClusterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update clusters');
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'environment' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ];
    }
}