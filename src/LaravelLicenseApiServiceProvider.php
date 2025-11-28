<?php

declare(strict_types=1);

namespace Akira\LaravelLicenseApi;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

final class LaravelLicenseApiServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('laravel-licence-api')
            ->hasConfigFile('licence-api')
            ->hasConfigFile('route-attributes');
    }

    public function packageRegistered(): void
    {
        $this->app->bind('laravel-licence-api', function () {
            return new LaravelLicenseApi();
        });
    }
}