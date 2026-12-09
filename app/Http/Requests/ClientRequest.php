<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $clientId = $this->route('klien')?->id ?? $this->route('klien');

        return [
            'nik' => ['required', 'string', 'max:18', Rule::unique('clients', 'nik')->ignore($clientId)],
            'name' => ['required', 'string', 'max:64'],
            'gender' => ['required', Rule::in(['L', 'P'])],
            'birth_place' => ['required', 'string', 'max:64'],
            'birth_date' => ['required', 'date', 'before_or_equal:today'],
            'father_name' => ['required', 'string', 'max:64'],
            'mother_name' => ['required', 'string', 'max:64'],
            'address' => ['required', 'string', 'max:255'],
        ];
    }
}
