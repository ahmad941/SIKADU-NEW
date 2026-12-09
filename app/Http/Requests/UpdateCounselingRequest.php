<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCounselingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'counseling_master_ids' => ['required', 'array', 'min:1'],
            'counseling_master_ids.*' => ['integer', 'exists:counseling_masters,id'],
            'counseling_note' => ['required', 'string'],
        ];
    }
}
