<?php

declare(strict_types=1);

use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Facades\Gate;
use Livewire\Livewire;
use WeArePixel\Inlay\Enums\PageStatus;
use WeArePixel\Inlay\Facades\Inlay;
use WeArePixel\Inlay\Livewire\PageCreate;
use WeArePixel\Inlay\Livewire\PageEditor;
use WeArePixel\Inlay\Livewire\PageIndex;
use WeArePixel\Inlay\Livewire\SiteSettingsEditor;
use WeArePixel\Inlay\Models\Page;
use WeArePixel\Inlay\Models\SiteSetting;
use WeArePixel\Inlay\Schema\Settings;

beforeEach(function () {
    config()->set('inlay.admin.ability', 'inlay.manage-pages');

    $this->allowed = true;
    Gate::define('inlay.manage-pages', fn (?User $user) => $this->allowed);

    $this->actingAs(User::forceCreate(['name' => 'Editor', 'email' => 'editor@example.com', 'password' => 'x']));
});

it('refuses to mount any admin component when the ability is denied', function (string $component, array $params) {
    $this->allowed = false;

    Livewire::test($component, $params)->assertForbidden();
})->with([
    'index' => [PageIndex::class, []],
    'create' => [PageCreate::class, []],
    'site settings' => [SiteSettingsEditor::class, []],
]);

it('refuses to mount the editor when the ability is denied', function () {
    $this->allowed = false;
    $page = Page::create(['title' => 'Home', 'path' => 'home']);

    Livewire::test(PageEditor::class, ['page' => $page])->assertForbidden();
});

it('does not delete a page once the ability is revoked mid-session', function () {
    $page = Page::create(['title' => 'Home', 'path' => 'home']);
    $component = Livewire::test(PageIndex::class);

    $this->allowed = false;
    $component->call('delete', $page->id);

    expect(Page::find($page->id))->not->toBeNull();
});

it('does not publish once the ability is revoked mid-session', function () {
    $page = Page::create(['title' => 'Home', 'path' => 'home']);
    $component = Livewire::test(PageEditor::class, ['page' => $page]);

    $this->allowed = false;
    $component->call('publish');

    expect($page->fresh()->status)->toBe(PageStatus::Draft);
});

it('does not save a site setting once the ability is revoked mid-session', function () {
    Inlay::siteSettings('contact', Settings::make()->text('phone'));
    $component = Livewire::test(SiteSettingsEditor::class);

    $this->allowed = false;
    $component->set('editingProps.phone', '0400 000 000');

    expect(SiteSetting::where('handle', 'contact')->exists())->toBeFalse();
});

it('passes the page to the ability, so a gate can scope access per page', function () {
    $home = Page::create(['title' => 'Home', 'path' => 'home']);
    $about = Page::create(['title' => 'About', 'path' => 'about']);
    Gate::define('inlay.manage-pages', fn (?User $user, ?Page $page = null) => $page?->is($home) ?? true);

    Livewire::test(PageEditor::class, ['page' => $home])->assertOk();
    Livewire::test(PageEditor::class, ['page' => $about])->assertForbidden();
});

it('forbids the preview route when the ability is denied', function () {
    $page = Page::create(['title' => 'Home', 'path' => 'home']);
    $this->allowed = false;

    $this->get(route('inlay.admin.pages.preview', $page))->assertForbidden();
});

it('locks the admin until an ability is set and defined', function (?string $ability) {
    config()->set('inlay.admin.ability', $ability);
    $page = Page::create(['title' => 'Home', 'path' => 'home']);

    foreach ([PageIndex::class, PageCreate::class, SiteSettingsEditor::class] as $component) {
        Livewire::test($component)->assertForbidden();
    }

    Livewire::test(PageEditor::class, ['page' => $page])->assertForbidden();
    $this->get(route('inlay.admin.pages.preview', $page))->assertForbidden();
})->with([
    'none set' => [null],
    'blank' => [''],
    'no gate defined' => ['nobody.defined-this'],
]);

it('ships locked', function () {
    expect((require __DIR__.'/../../config/inlay.php')['admin']['ability'])->toBe('inlay.manage-pages');
});

it('leaves access to the route middleware when the ability is false', function () {
    config()->set('inlay.admin.ability', false);
    $this->allowed = false;

    Livewire::test(PageIndex::class)->assertOk();
});

it('does not delete a page the ability refuses, even from a page list it allows', function () {
    $home = Page::create(['title' => 'Home', 'path' => 'home']);
    $about = Page::create(['title' => 'About', 'path' => 'about']);
    Gate::define('inlay.manage-pages', fn (?User $user, ?Page $page = null) => $page === null || $page->is($home));

    Livewire::test(PageIndex::class)->call('delete', $about->id)->assertForbidden();
    Livewire::test(PageIndex::class)->call('delete', $home->id)->assertOk();

    expect(Page::pluck('id')->all())->toBe([$about->id]);
});

it('stops an editor limited to one page from taking the homepage from another', function () {
    $homepage = Page::create(['title' => 'Home', 'path' => 'home', 'is_homepage' => true]);
    $own = Page::create(['title' => 'Venue', 'path' => 'venue']);
    config(['inlay.admin.ability' => 'edit-own-page']);
    Gate::define('edit-own-page', fn (?User $user, ?Page $page = null) => $page === null || $page->is($own));

    Livewire::test(PageEditor::class, ['page' => $own])
        ->set('pageIsHomepage', true)
        ->call('savePageSettings')
        ->assertForbidden();

    Livewire::test(PageCreate::class)
        ->set('title', 'New home')
        ->set('isHomepage', true)
        ->call('save')
        ->assertForbidden();

    expect($homepage->fresh()->is_homepage)->toBeTrue()
        ->and(Page::count())->toBe(2);
});
