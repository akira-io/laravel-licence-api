<?php

declare(strict_types=1);

namespace Akira\LaravelLicenseApi\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property-read int $id
 * @property-read string $key
 * @property-read string $type
 * @property-read string $status
 * @property-read int $max_activations
 * @property-read int $max_seats
 * @property-read bool $fallback
 * @property-read array<string, mixed>|null $scopes
 * @property-read array<string, mixed>|null $meta
 * @property-read \Carbon\CarbonInterface|null $expires_at
 * @property-read \Carbon\CarbonInterface|null $grace_ends_at
 * @property-read \Carbon\CarbonInterface $created_at
 * @property-read \Carbon\CarbonInterface $updated_at
 */
final class LicenseResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'key' => $this->key,
            'type' => $this->type,
            'status' => $this->status,
            'max_activations' => $this->max_activations,
            'max_seats' => $this->max_seats,
            'fallback' => $this->fallback,
            'scopes' => $this->scopes,
            'meta' => $this->meta,
            'expires_at' => $this->expires_at?->toIso8601String(),
            'grace_ends_at' => $this->grace_ends_at?->toIso8601String(),
            'created_at' => $this->created_at->toIso8601String(),
            'updated_at' => $this->updated_at->toIso8601String(),
        ];
    }
}
