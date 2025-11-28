<?php

declare(strict_types=1);

namespace Akira\LaravelLicenseApi\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class ValidateLicenseRequest extends FormRequest
{
    /** @return array<string, string> */
    public function rules(): array
    {
        return [
            'key' => 'required|string|min:10|max:255',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }

    public function getKey(): string
    {
        return $this->input('key');
    }
}
