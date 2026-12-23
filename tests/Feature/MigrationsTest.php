<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Schema;
use WeArePixel\Inlay\Actions\PublishPage;
use WeArePixel\Inlay\Models\Page;
use WeArePixel\Inlay\Models\SiteSetting;

it('prefixes every table, leaving names an app may own alone', function () {
    foreach (['pages', 'page_sections', 'page_revisions', 'declarative_sections', 'site_settings'] as $table) {
        expect(Schema::hasTable("inlay_{$table}"))->toBeTrue()
            ->and(Schema::hasTable($table))->toBeFalse();
    }
});

it('keeps using the table names an existing install sets', function () {
    config(['inlay.tables' => [
        'pages' => 'pages',
        'page_sections' => 'page_sections',
        'page_revisions' => 'page_revisions',
        'declarative_sections' => 'declarative_sections',
    ]]);

    foreach (glob(__DIR__.'/../../database/migrations/*.php') as $migration) {
        if (! str_contains($migration, 'site_settings')) {
            (require $migration)->up();
        }
    }

    $page = Page::create(['title' => 'Home', 'path' => 'home']);
    $page->sections()->create(['handle' => 'test-hero', 'order' => 0]);

    $this->assertDatabaseCount('pages', 1)
        ->assertDatabaseCount('page_sections', 1)
        ->assertDatabaseCount('inlay_pages', 0);

    $page->sections()->delete();
    app(PublishPage::class)->execute($page);
    $this->assertDatabaseCount('page_revisions', 1);

    expect((new SiteSetting)->getTable())->toBe('inlay_site_settings');
});
