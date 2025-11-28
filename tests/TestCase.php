<?php

declare(strict_types=1);

namespace Akira\LaravelLicenseApi\Tests;

use Orchestra\Testbench\TestCase as BaseTestCase;
use Spatie\RouteAttributes\RouteAttributesServiceProvider;

abstract class TestCase extends BaseTestCase
{
    protected function getPackageProviders($app): array
    {
        return [
            RouteAttributesServiceProvider::class,
            'Akira\\LaravelLicense\\LaravelLicenseServiceProvider',
            'Akira\\LaravelLicenseApi\\LaravelLicenseApiServiceProvider',
        ];
    }

    protected function defineDatabaseMigrations(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../../laravel-license-core/database/migrations');
    }

    protected function getEnvironmentSetUp($app): void
    {
        parent::getEnvironmentSetUp($app);

        $app['config']->set('route-attributes.directories', [
            __DIR__ . '/../src/Controllers',
        ]);
    }
}