<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CounselingMasterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $masterId = $this->route('master_penyuluhan')?->id ?? $this->route('master_penyuluhan');

        return [
            'code' => ['required', 'string', 'max:10', Rule::unique('counseling_masters', 'code')->ignore($masterId)],
            'title' => ['required', 'string', 'max:128'],
            'content' => ['required', 'string'],
        ];
    }
}
