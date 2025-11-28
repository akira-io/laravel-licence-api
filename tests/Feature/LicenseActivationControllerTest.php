<?php

declare(strict_types=1);

use Akira\LaravelLicense\Models\License;
use Akira\LaravelLicense\Models\LicenseActivation;

it('can list license activations', function () {
    $license = License::factory()->create();
    LicenseActivation::factory()->count(2)->for($license)->create();

    $response = $this->getJson("/api/v1/licenses/{$license->id}/activations");

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'license_id',
                    'domain',
                    'machine_hash',
                    'created_at',
                    'updated_at',
                ],
            ],
        ]);
});

it('can show a single activation', function () {
    $license = License::factory()->create();
    $activation = LicenseActivation::factory()->for($license)->create();

    $response = $this->getJson("/api/v1/licenses/{$license->id}/activations/{$activation->id}");

    $response->assertOk()
        ->assertJsonFragment([
            'id' => $activation->id,
            'license_id' => $license->id,
            'domain' => $activation->domain,
        ]);
});

it('can create a license activation', function () {
    $license = License::factory()->create();

    $response = $this->postJson("/api/v1/licenses/{$license->id}/activations", [
        'license_id' => $license->id,
        'domain' => 'example.com',
        'machine_hash' => 'abc123def456',
        'ip' => '192.168.1.1',
        'user_agent' => 'Mozilla/5.0',
    ]);

    $response->assertCreated()
        ->assertJsonFragment([
            'license_id' => $license->id,
            'domain' => 'example.com',
            'machine_hash' => 'abc123def456',
        ]);
});

it('can delete a license activation', function () {
    $license = License::factory()->create();
    $activation = LicenseActivation::factory()->for($license)->create();

    $response = $this->deleteJson("/api/v1/licenses/{$license->id}/activations/{$activation->id}");

    $response->assertNoContent();

    $this->assertDatabaseMissing('license_activations', ['id' => $activation->id]);
});
