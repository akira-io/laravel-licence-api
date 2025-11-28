<?php

declare(strict_types=1);

namespace Akira\LaravelLicenseApi\Controllers;

use Akira\LaravelLicense\Models\License;
use Akira\LaravelLicenseApi\Resources\LicenseCollection;
use Akira\LaravelLicenseApi\Resources\LicenseResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Spatie\RouteAttributes\Attributes\Get;
use Spatie\RouteAttributes\Attributes\Post;
use Spatie\RouteAttributes\Attributes\Put;
use Spatie\RouteAttributes\Attributes\Delete;
use Spatie\RouteAttributes\Attributes\Middleware;

#[Middleware('api')]
final class LicenseController extends Controller
{
    #[Get('/api/v1/licenses')]
    public function index(): LicenseCollection
    {
        $licenses = License::query()->paginate();

        return new LicenseCollection($licenses);
    }

    #[Get('/api/v1/licenses/{license}')]
    public function show(License $license): LicenseResource
    {
        return new LicenseResource($license);
    }

    #[Post('/api/v1/licenses')]
    public function store(): JsonResponse
    {
        return response()->json(['message' => 'Not implemented'], 501);
    }

    #[Put('/api/v1/licenses/{license}')]
    public function update(License $license): JsonResponse
    {
        return response()->json(['message' => 'Not implemented'], 501);
    }

    #[Delete('/api/v1/licenses/{license}')]
    public function destroy(License $license): JsonResponse
    {
        return response()->json(['message' => 'Not implemented'], 501);
    }
}
