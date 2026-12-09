<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->route('user')?->id ?? $this->route('user');

        return [
            'username' => ['required', 'string', 'max:32', Rule::unique('users', 'username')->ignore($userId)],
            'name' => ['required', 'string', 'max:64'],
            'email' => ['nullable', 'email', 'max:100', Rule::unique('users', 'email')->ignore($userId)],
            'role' => ['required', Rule::in(['administrator', 'kader'])],
            'password' => [$this->isMethod('POST') ? 'required' : 'nullable', 'string', 'min:6'],
        ];
    }
}
