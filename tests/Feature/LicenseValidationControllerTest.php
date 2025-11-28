<?php

declare(strict_types=1);

use Akira\LaravelLicense\Models\License;

it('can validate a license by key', function () {
    $license = License::factory()->create(['key' => 'TEST-KEY-12345']);

    $response = $this->postJson('/api/v1/licenses/validate', [
        'key' => 'TEST-KEY-12345',
    ]);

    $response->assertOk()
        ->assertJsonFragment([
            'id' => $license->id,
            'key' => 'TEST-KEY-12345',
        ]);
});

it('returns 404 when validating non-existent license', function () {
    $response = $this->postJson('/api/v1/licenses/validate', [
        'key' => 'NON-EXISTENT-KEY',
    ]);

    $response->assertNotFound();
});

it('validates license key format', function () {
    $response = $this->postJson('/api/v1/licenses/validate', [
        'key' => 'short',
    ]);

    $response->assertUnprocessable();
});
