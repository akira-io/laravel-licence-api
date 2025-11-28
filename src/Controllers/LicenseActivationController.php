<?php

declare(strict_types=1);

namespace Akira\LaravelLicenseApi\Controllers;

use Akira\LaravelLicense\Models\License;
use Akira\LaravelLicense\Models\LicenseActivation;
use Akira\LaravelLicenseApi\Requests\CreateLicenseActivationRequest;
use Akira\LaravelLicenseApi\Resources\LicenseActivationResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Routing\Controller;
use Spatie\RouteAttributes\Attributes\Get;
use Spatie\RouteAttributes\Attributes\Post;
use Spatie\RouteAttributes\Attributes\Delete;
use Spatie\RouteAttributes\Attributes\Middleware;

#[Middleware('api')]
final class LicenseActivationController extends Controller
{
    #[Get('/api/v1/licenses/{license}/activations')]
    public function index(License $license): ResourceCollection
    {
        $activations = $license->activations()->paginate();

        return LicenseActivationResource::collection($activations);
    }

    #[Get('/api/v1/licenses/{license}/activations/{activation}')]
    public function show(License $license, LicenseActivation $activation): LicenseActivationResource
    {
        if ($activation->license_id !== $license->id) {
            abort(404);
        }

        return new LicenseActivationResource($activation);
    }

    #[Post('/api/v1/licenses/{license}/activations')]
    public function store(License $license, CreateLicenseActivationRequest $request): JsonResponse
    {
        if ($request->getLicenseId() !== $license->id) {
            return response()->json(
                ['message' => 'License ID mismatch'],
                422
            );
        }

        $activation = LicenseActivation::create([
            'license_id' => $request->getLicenseId(),
            'domain' => $request->getDomain(),
            'machine_hash' => $request->getMachineHash(),
            'ip' => $request->getIp(),
            'user_agent' => $request->getUserAgent(),
        ]);

        return response()->json(
            new LicenseActivationResource($activation),
            201
        );
    }

    #[Delete('/api/v1/licenses/{license}/activations/{activation}')]
    public function destroy(License $license, LicenseActivation $activation): JsonResponse
    {
        if ($activation->license_id !== $license->id) {
            abort(404);
        }

        $activation->delete();

        return response()->json(null, 204);
    }
}
