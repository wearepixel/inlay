<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Gate;
use WeArePixel\Inlay\Facades\Inlay;
use WeArePixel\Inlay\Support\SectionRegistry;
use WeArePixel\Inlay\Tests\Fixtures\TestHeroSection;

it('fails and says how to fix an unguarded admin with no sections', function () {
    $this->artisan('inlay:doctor')
        ->expectsOutputToContain("Set config('inlay.admin.ability')")
        ->expectsOutputToContain('Add sections to resources/views/inlay/sections')
        ->assertFailed();
});

it('fails when the configured ability has no gate behind it', function () {
    config(['inlay.admin.ability' => 'inlay.manage-pages', 'inlay.sections' => ['hero' => TestHeroSection::class]]);
    app()->forgetInstance(SectionRegistry::class);

    $this->artisan('inlay:doctor')->assertFailed();
});

it('fails when no ability is set, because nobody can open the admin', function () {
    config(['inlay.admin.ability' => null, 'inlay.admin.middleware' => ['web', 'auth'], 'inlay.sections' => ['hero' => TestHeroSection::class]]);
    app()->forgetInstance(SectionRegistry::class);

    $this->artisan('inlay:doctor')->expectsOutputToContain("Set config('inlay.admin.ability')")->assertFailed();
});

it('passes once the admin is guarded and sections are registered', function () {
    config(['inlay.admin.ability' => 'inlay.manage-pages', 'inlay.sections' => ['hero' => TestHeroSection::class]]);
    app()->forgetInstance(SectionRegistry::class);
    Gate::define('inlay.manage-pages', fn ($user = null) => true);
    Inlay::previewView('host-preview');

    $this->artisan('inlay:doctor')
        ->expectsOutputToContain('Inlay is ready.')
        ->assertSuccessful();
});
