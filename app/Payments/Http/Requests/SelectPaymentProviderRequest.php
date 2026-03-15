<?php

namespace App\Payments\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class SelectPaymentProviderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'provider' => ['required', 'string'],
        ];
    }
}
