<?php

declare(strict_types=1);

use Akira\LaravelLicense\Models\License;

it('can list licenses', function () {
    License::factory()->count(3)->create();

    $response = $this->getJson('/api/v1/licenses');

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'key',
                    'type',
                    'status',
                    'max_activations',
                    'max_seats',
                    'fallback',
                    'created_at',
                    'updated_at',
                ],
            ],
        ]);
});

it('can show a single license', function () {
    $license = License::factory()->create();

    $response = $this->getJson("/api/v1/licenses/{$license->id}");

    $response->assertOk()
        ->assertJsonFragment([
            'id' => $license->id,
            'key' => $license->key,
            'type' => $license->type,
            'status' => $license->status,
        ]);
});

it('returns 404 for non-existent license', function () {
    $response = $this->getJson('/api/v1/licenses/999');

    $response->assertNotFound();
});
