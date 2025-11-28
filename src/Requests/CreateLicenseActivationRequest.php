<?php

declare(strict_types=1);

namespace Akira\LaravelLicenseApi\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class CreateLicenseActivationRequest extends FormRequest
{
    /** @return array<string, string> */
    public function rules(): array
    {
        return [
            'license_id' => 'required|integer|exists:licenses,id',
            'domain' => 'required|string|min:3|max:255',
            'machine_hash' => 'required|string|min:10|max:255',
            'ip' => 'nullable|ip',
            'user_agent' => 'nullable|string|max:500',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }

    public function getLicenseId(): int
    {
        return (int) $this->input('license_id');
    }

    public function getDomain(): string
    {
        return $this->input('domain');
    }

    public function getMachineHash(): string
    {
        return $this->input('machine_hash');
    }

    public function getIp(): ?string
    {
        return $this->input('ip');
    }

    public function getUserAgent(): ?string
    {
        return $this->input('user_agent');
    }
}
