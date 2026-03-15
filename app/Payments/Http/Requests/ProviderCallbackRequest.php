<?php

namespace App\Payments\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class ProviderCallbackRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'string', Rule::in(['succeeded', 'failed'])],
            'provider' => ['sometimes', 'string'],
            'provider_reference' => ['sometimes', 'string'],
            'payload' => ['sometimes', 'array'],
        ];
    }
}
