<?php

declare(strict_types=1);

use Livewire\Livewire;
use WeArePixel\Inlay\Actions\PublishPage;
use WeArePixel\Inlay\Livewire\PageEditor;
use WeArePixel\Inlay\Models\Page;
use WeArePixel\Inlay\Tests\Fixtures\TestHeroSection;

beforeEach(function () {
    config(['inlay.sections' => [
        'test-hero' => TestHeroSection::class,
    ]]);
});

it('lists revisions and restores a chosen one', function () {
    $page = Page::create(['title' => 'Home', 'path' => 'home']);
    $page->sections()->create(['handle' => 'test-hero', 'order' => 0, 'settings' => ['heading' => 'Original', 'layout' => 'image-right']]);
    $original = app(PublishPage::class)->execute($page);

    $page->sections()->first()->update(['settings' => ['heading' => 'Edited', 'layout' => 'image-right']]);
    app(PublishPage::class)->execute($page);

    Livewire::test(PageEditor::class, ['page' => $page])
        ->call('toggleHistory')
        ->call('restore', $original->id)
        ->assertOk()
        ->call('toggleHistory')
        ->assertSee('Restored from revision');

    expect($page->sections()->first()->settings['heading'])->toBe('Original');
});

it('puts the restored title and search details back in the settings form, keeping an unsaved path', function () {
    $page = Page::create(['title' => 'Original', 'path' => 'home', 'meta_title' => 'Original meta', 'meta_description' => 'Original description']);
    $original = app(PublishPage::class)->execute($page);
    $page->update(['title' => 'Changed', 'meta_title' => 'Changed meta', 'meta_description' => null]);

    Livewire::test(PageEditor::class, ['page' => $page])
        ->set('pagePath', 'typed-but-not-saved')
        ->call('restore', $original->id)
        ->assertSet('pageTitle', 'Original')
        ->assertSet('pageMetaTitle', 'Original meta')
        ->assertSet('pageMetaDescription', 'Original description')
        ->assertSet('pagePath', 'typed-but-not-saved')
        ->call('savePageSettings');

    expect($page->fresh())
        ->title->toBe('Original')
        ->meta_title->toBe('Original meta')
        ->meta_description->toBe('Original description');
});
