<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ActionMasterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $masterId = $this->route('master_tindakan')?->id ?? $this->route('master_tindakan');

        return [
            'code' => ['required', 'string', 'max:10', Rule::unique('action_masters', 'code')->ignore($masterId)],
            'name' => ['required', 'string', 'max:64'],
            'type' => ['required', Rule::in(['imunisasi', 'vitamin'])],
            'description' => ['nullable', 'string', 'max:255'],
        ];
    }
}
