<?php

declare(strict_types=1);

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use WeArePixel\Inlay\Facades\Inlay;
use WeArePixel\Inlay\Livewire\PageEditor;
use WeArePixel\Inlay\Livewire\SiteSettingsEditor;
use WeArePixel\Inlay\Models\Page;
use WeArePixel\Inlay\Schema\Settings;

it('never stores a file that is not an image, whatever the field is called', function (string $component, string $field) {
    Storage::fake('public');
    Inlay::siteSettings('contact', Settings::make()->image('logo'));
    $parameters = $component === PageEditor::class ? ['page' => Page::create(['title' => 'Home', 'path' => 'home'])] : [];

    Livewire::test($component, $parameters)
        ->set("imageUploads.{$field}", UploadedFile::fake()->createWithContent('page.html', '<script>alert(1)</script>'))
        ->assertHasErrors();

    expect(Storage::disk('public')->allFiles('inlay'))->toBe([]);
})->with(['page editor' => PageEditor::class, 'site settings' => SiteSettingsEditor::class])->with(['plain name' => 'logo', 'escaped dot' => 'a\.b', 'wildcard' => '*']);
