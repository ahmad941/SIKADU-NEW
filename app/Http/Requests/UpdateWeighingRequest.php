<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateWeighingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'height' => ['required', 'numeric', 'min:0', 'max:200'],
            'weight' => ['required', 'numeric', 'min:0', 'max:100'],
        ];
    }
}
