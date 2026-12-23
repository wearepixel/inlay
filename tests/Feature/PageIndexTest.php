<?php

declare(strict_types=1);

use Livewire\Livewire;
use WeArePixel\Inlay\Actions\SetPageAsHomepage;
use WeArePixel\Inlay\Enums\PageStatus;
use WeArePixel\Inlay\Livewire\PageIndex;
use WeArePixel\Inlay\Models\Page;

it('lists pages, most recently updated first', function () {
    $older = Page::create(['title' => 'About', 'path' => 'about']);
    $older->forceFill(['updated_at' => now()->subDay()])->save();

    Page::create(['title' => 'Home', 'path' => 'home']);

    Livewire::test(PageIndex::class)
        ->assertSeeInOrder(['Home', 'About']);
});

it('filters pages by title search', function () {
    Page::create(['title' => 'Welcome', 'path' => 'welcome']);
    Page::create(['title' => 'Contact', 'path' => 'contact']);

    Livewire::test(PageIndex::class)
        ->set('search', 'Contact')
        ->assertSee('Contact')
        ->assertDontSee('Welcome');
});

it('deletes a page', function () {
    $page = Page::create(['title' => 'Home', 'path' => 'home']);

    Livewire::test(PageIndex::class)
        ->call('delete', $page->id)
        ->assertOk();

    expect(Page::find($page->id))->toBeNull();
});

it('paginates with its own inlay-owned view, never Laravel\'s default Tailwind pagination markup', function () {
    for ($i = 1; $i <= 25; $i++) {
        Page::create(['title' => "Page {$i}", 'path' => "page-{$i}"]);
    }

    $html = Livewire::test(PageIndex::class)->html();

    expect($html)
        ->toContain('inlay-pagination')
        ->not->toContain('inline-flex items-center px-4 py-2') // Laravel's bundled Tailwind pagination view
        ->not->toContain('bg-blue-500')
        ->not->toContain('btn-primary'); // a Bootstrap-flavoured pagination view would use this instead
});

it('filters pages by status via the All/Draft/Published tabs, defaulting to all', function () {
    Page::create(['title' => 'Draft Page', 'path' => 'draft-page']);
    $published = Page::create(['title' => 'Published Page', 'path' => 'published-page']);
    $published->update(['status' => PageStatus::Published]);

    Livewire::test(PageIndex::class)
        ->assertSee('Draft Page')
        ->assertSee('Published Page')
        ->call('filterByStatus', 'draft')
        ->assertSee('Draft Page')
        ->assertDontSee('Published Page')
        ->call('filterByStatus', 'published')
        ->assertDontSee('Draft Page')
        ->assertSee('Published Page')
        ->call('filterByStatus', 'all')
        ->assertSee('Draft Page')
        ->assertSee('Published Page');
});

it('resets pagination when the status filter changes', function () {
    for ($i = 1; $i <= 25; $i++) {
        Page::create(['title' => "Page {$i}", 'path' => "page-{$i}"]);
    }

    Livewire::test(PageIndex::class)
        ->call('nextPage')
        ->assertSet('paginators.page', 2)
        ->call('filterByStatus', 'draft')
        ->assertSet('paginators.page', 1);
});

it('shows a distinct Homepage badge alongside the status badge, without hiding the public path', function () {
    $homepage = Page::create(['title' => 'Home', 'path' => 'home']);
    app(SetPageAsHomepage::class)->execute($homepage);

    $html = Livewire::test(PageIndex::class)->html();

    expect($html)
        ->toContain('inlay-badge--homepage')
        ->toContain('Homepage')
        ->toContain('home'); // the public path is still shown, not replaced by the badge
});

it('shows the homepage at its root url rather than as having no public path', function () {
    Page::create(['title' => 'Home', 'is_homepage' => true]);

    Livewire::test(PageIndex::class)
        ->assertDontSee('No public path')
        ->assertSee('/');
});

it('moves to the last page when a delete empties the current one', function () {
    foreach (range(1, 21) as $number) {
        Page::create(['title' => "Page {$number}", 'path' => "page-{$number}"]);
    }

    $component = Livewire::test(PageIndex::class)->call('gotoPage', 2);
    $onLastPage = $component->viewData('pages')->first();

    $component->call('delete', $onLastPage->id);

    expect($component->viewData('pages')->currentPage())->toBe(1)
        ->and($component->viewData('pages'))->toHaveCount(20);
});

it('keeps the search and filter when moving between pages of results', function () {
    foreach (range(1, 25) as $number) {
        Page::create(['title' => "Venue {$number}", 'path' => "venue-{$number}"]);
        Page::create(['title' => "Article {$number}", 'path' => "article-{$number}"]);
    }

    Livewire::test(PageIndex::class)
        ->set('search', 'Venue')
        ->call('filterByStatus', 'draft')
        ->call('nextPage')
        ->assertSee('Page 2 of 2')
        ->assertSee('Showing 21 to 25 of 25')
        ->assertDontSee('Article');
});

it('shows the date a page changed in the editors\' timezone, and the count on a single page of results', function () {
    config(['inlay.admin.timezone' => 'Australia/Brisbane']);
    $this->travelTo('2026-03-01 20:00:00');
    Page::create(['title' => 'About', 'path' => 'about']);

    Livewire::test(PageIndex::class)
        ->assertSeeHtml('>2 Mar 2026</time>')
        ->assertSee('Showing 1 to 1 of 1')
        ->assertDontSeeHtml('data-test="pagination-next"');
});
