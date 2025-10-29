<?php

namespace App\Http\Requests\Payments;

use Illuminate\Foundation\Http\FormRequest;

class InitiateMoMoPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'msisdn' => ['required', 'string', 'min:8', 'max:20'],
        ];
    }

    public function msisdn(): string
    {
        return $this->input('msisdn');
    }
}
