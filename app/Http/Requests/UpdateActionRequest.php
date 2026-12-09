<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateActionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'action_master_ids' => ['nullable', 'array'],
            'action_master_ids.*' => ['integer', 'exists:action_masters,id'],
        ];
    }
}
