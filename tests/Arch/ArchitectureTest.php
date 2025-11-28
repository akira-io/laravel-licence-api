<?php

declare(strict_types=1);

use Akira\LaravelLicenseApi\Controllers;
use Akira\LaravelLicenseApi\Requests;
use Akira\LaravelLicenseApi\Resources;

arch('controllers are final and readonly')
    ->expect('Akira\LaravelLicenseApi\Controllers')
    ->toBeClasses()
    ->toExtend('Illuminate\Routing\Controller')
    ->toBeFinal();

arch('controllers use spatie route attributes')
    ->expect('Akira\LaravelLicenseApi\Controllers')
    ->toBeClasses()
    ->toHaveProperties();

arch('form requests extend FormRequest')
    ->expect('Akira\LaravelLicenseApi\Requests')
    ->toBeClasses()
    ->toExtend('Illuminate\Foundation\Http\FormRequest');

arch('form requests are final')
    ->expect('Akira\LaravelLicenseApi\Requests')
    ->toBeClasses()
    ->toBeFinal();

arch('resources extend JsonResource')
    ->expect('Akira\LaravelLicenseApi\Resources')
    ->toBeClasses()
    ->toExtend('Illuminate\Http\Resources\Json\JsonResource');

arch('code uses strict types')
    ->expect('Akira\LaravelLicenseApi')
    ->toUseStrictTypes();

arch('no debug functions allowed')
    ->expect('Akira\LaravelLicenseApi')
    ->not->toUse(['dd', 'dump', 'die', 'var_dump']);
