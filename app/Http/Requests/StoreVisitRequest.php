<?php

namespace App\Http\Requests;

use App\Models\PosyanduVisit;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreVisitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'client_id' => ['required', 'integer', 'exists:clients,id'],
            'visited_at' => ['required', 'date'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $period = Carbon::parse($this->input('visited_at'))->format('Y-m');
            $exists = PosyanduVisit::query()
                ->where('period', $period)
                ->where('client_id', $this->input('client_id'))
                ->exists();

            if ($exists) {
                $validator->errors()->add(
                    'client_id',
                    "Klien sudah terdaftar pada periode {$period}."
                );
            }
        });
    }
}
