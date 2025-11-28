<?php

declare(strict_types=1);

namespace Akira\LaravelLicenseApi\Controllers;

use Akira\LaravelLicense\Models\License;
use Akira\LaravelLicenseApi\Requests\ValidateLicenseRequest;
use Akira\LaravelLicenseApi\Resources\LicenseResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Spatie\RouteAttributes\Attributes\Post;
use Spatie\RouteAttributes\Attributes\Middleware;

#[Middleware('api')]
final class LicenseValidationController extends Controller
{
    #[Post('/api/v1/licenses/validate')]
    public function validate(ValidateLicenseRequest $request): JsonResponse
    {
        $license = License::query()
            ->where('key', $request->getKey())
            ->first();

        if ($license === null) {
            return response()->json(
                ['message' => 'License not found'],
                404
            );
        }

        return response()->json(new LicenseResource($license));
    }
}
