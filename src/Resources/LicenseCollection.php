<?php

declare(strict_types=1);

namespace Akira\LaravelLicenseApi\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

final class LicenseCollection extends ResourceCollection
{
    public $collectionResourceClass = LicenseResource::class;

    /** @return array<string, mixed> */
    public function toArray($request): array
    {
        return parent::toArray($request);
    }
}
