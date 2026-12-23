<?php

declare(strict_types=1);

use WeArePixel\Inlay\Actions\PublishPage;
use WeArePixel\Inlay\Actions\RestorePageRevision;
use WeArePixel\Inlay\Actions\UpdatePageSettings;
use WeArePixel\Inlay\Facades\Inlay;
use WeArePixel\Inlay\Models\Page;

it('falls back to the title when no meta title is set', function () {
    $page = Page::create(['title' => 'About Us']);

    expect($page->effectiveMetaTitle())->toBe('About Us');
});

it('uses the explicit meta title when one is set', function () {
    $page = Page::create(['title' => 'About Us', 'meta_title' => 'All About Us']);

    expect($page->effectiveMetaTitle())->toBe('All About Us');
});

it('has no effective meta description when none is set', function () {
    $page = Page::create(['title' => 'About Us']);

    expect($page->effectiveMetaDescription())->toBeNull();
});

it('keeps the published title and search details on the public page until the next publish', function () {
    Inlay::pageRoutes(prefix: 'pages', view: 'public-page-view');

    $page = Page::create(['title' => 'Original title', 'path' => 'about', 'meta_description' => 'Original description']);
    app(PublishPage::class)->execute($page);

    app(UpdatePageSettings::class)->execute($page, 'Edited title', 'about', 'Edited meta title', 'Edited description', false);

    $this->get('/pages/about')
        ->assertSee('<title>Original title</title>', false)
        ->assertSee('Original description')
        ->assertDontSee('Edited');

    app(PublishPage::class)->execute($page);

    $this->get('/pages/about')
        ->assertSee('<title>Edited meta title</title>', false)
        ->assertSee('Edited description');
});

it('does not write the published title over the draft when a host saves the published page', function () {
    $page = Page::create(['title' => 'Original title', 'path' => 'about']);
    app(PublishPage::class)->execute($page);
    $page->update(['title' => 'Edited title']);

    $published = $page->asPublished();
    $published->update(['path' => 'about-us']);

    expect($published->title)->toBe('Original title')
        ->and($page->title)->toBe('Edited title')
        ->and($page->fresh())
        ->title->toBe('Edited title')
        ->path->toBe('about-us');
});

it('shows the page\'s own title when it has no published version', function () {
    $page = Page::create(['title' => 'About Us']);

    expect($page->asPublished()->title)->toBe('About Us');
});

it('restores metadata alongside sections when restoring a revision', function () {
    $page = Page::create(['title' => 'Original title', 'meta_title' => 'Original meta']);
    $original = app(PublishPage::class)->execute($page);

    $page->update(['title' => 'Edited title', 'meta_title' => 'Edited meta']);
    app(PublishPage::class)->execute($page);

    app(RestorePageRevision::class)->execute($original);

    expect($page->fresh()->title)->toBe('Original title')
        ->and($page->fresh()->meta_title)->toBe('Original meta');
});
