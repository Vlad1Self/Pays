<?php

namespace App\Payments\Http\Requests;

use App\Payments\Domain\PaymentProvider;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class CreatePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('currency')) {
            $this->merge([
                'currency' => strtoupper((string) $this->input('currency')),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'order_public_uuid' => ['required', 'string'],
            'provider' => ['sometimes', 'nullable', 'string', Rule::in(PaymentProvider::ALLOWED)],
            'meta' => ['sometimes', 'array'],
        ];
    }
}
