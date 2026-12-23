<?php

declare(strict_types=1);

use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Livewire\Livewire;
use WeArePixel\Inlay\Actions\CreatePage;
use WeArePixel\Inlay\Actions\PublishPage;
use WeArePixel\Inlay\Events\PageCreated;
use WeArePixel\Inlay\Events\PageDeleted;
use WeArePixel\Inlay\Events\PagePublished;
use WeArePixel\Inlay\Events\PageRestored;
use WeArePixel\Inlay\Events\PageSettingsUpdated;
use WeArePixel\Inlay\Events\SiteSettingUpdated;
use WeArePixel\Inlay\Facades\Inlay;
use WeArePixel\Inlay\Livewire\PageCreate;
use WeArePixel\Inlay\Livewire\PageEditor;
use WeArePixel\Inlay\Livewire\PageIndex;
use WeArePixel\Inlay\Livewire\SiteSettingsEditor;
use WeArePixel\Inlay\Models\Page;
use WeArePixel\Inlay\Pages\PageDefinitionRegistry;
use WeArePixel\Inlay\Schema\Settings;
use WeArePixel\Inlay\Tests\Fixtures\TestHeroSection;

beforeEach(function () {
    config(['inlay.sections' => ['test-hero' => TestHeroSection::class]]);
    $this->editor = User::forceCreate(['name' => 'Editor', 'email' => 'editor@example.com', 'password' => 'x']);
    $this->actingAs($this->editor);
    Event::fake([PageCreated::class, PageDeleted::class, PagePublished::class, PageRestored::class, PageSettingsUpdated::class, SiteSettingUpdated::class]);
});

it('announces a page being created', function () {
    Livewire::test(PageCreate::class)->set('title', 'Home')->set('path', 'home')->call('save');

    Event::assertDispatched(PageCreated::class, fn (PageCreated $event) => $event->page->title === 'Home' && $event->userId === $this->editor->id);
});

it('announces a publish with the version it made', function () {
    $page = Page::create(['title' => 'Home', 'path' => 'home']);

    Livewire::test(PageEditor::class, ['page' => $page])->call('publish');

    Event::assertDispatched(PagePublished::class, fn (PagePublished $event) => $event->page->is($page)
        && $event->revision->is($page->revisions()->first())
        && $event->userId === $this->editor->id);
});

it('stays quiet when a publish is refused', function () {
    $page = Page::create(['title' => 'Home', 'path' => 'home', 'definition' => null]);
    $page->sections()->create(['handle' => 'not-registered', 'order' => 0]);

    Livewire::test(PageEditor::class, ['page' => $page])->call('publish')->assertDispatched('publish-blocked');

    Event::assertNotDispatched(PagePublished::class);
});

it('announces a restore, and the publish it causes', function () {
    $page = Page::create(['title' => 'Home', 'path' => 'home']);
    $original = app(PublishPage::class)->execute($page);

    Livewire::test(PageEditor::class, ['page' => $page])->call('restore', $original->id);

    Event::assertDispatched(PageRestored::class, fn (PageRestored $event) => $event->restored->is($original)
        && $event->published?->is($page->revisions()->latest('id')->first())
        && $event->userId === $this->editor->id);
    Event::assertDispatchedTimes(PagePublished::class, 2);
});

it('announces changed page settings with their old values, and nothing when none changed', function () {
    $page = Page::create(['title' => 'About', 'path' => 'about-us']);
    $component = Livewire::test(PageEditor::class, ['page' => $page])->call('savePageSettings');

    Event::assertNotDispatched(PageSettingsUpdated::class);

    $component->set('pagePath', 'about')->set('pageIsHomepage', true)->call('savePageSettings');

    Event::assertDispatched(PageSettingsUpdated::class, fn (PageSettingsUpdated $event) => $event->previous === ['path' => 'about-us', 'is_homepage' => false]
        && $event->page->path === 'about'
        && $event->userId === $this->editor->id);
});

it('announces a delete with the page it removed, even to a queued listener', function () {
    $page = Page::create(['title' => 'Home', 'path' => 'home']);

    Livewire::test(PageIndex::class)->call('delete', $page->id);

    Event::assertDispatched(PageDeleted::class, function (PageDeleted $event) {
        $queued = unserialize(serialize($event));

        return $queued->page->title === 'Home' && $queued->userId === $this->editor->id;
    });
});

it('announces a changed site setting', function () {
    Inlay::siteSettings('contact', Settings::make()->text('phone'));

    Livewire::test(SiteSettingsEditor::class)->set('editingProps.phone', '0400 000 000');

    Event::assertDispatched(SiteSettingUpdated::class, fn (SiteSettingUpdated $event) => [$event->group, $event->field, $event->value, $event->userId] === ['contact', 'phone', '0400 000 000', $this->editor->id]);
});

it('stays quiet when the surrounding transaction rolls back', function () {
    try {
        DB::transaction(function () {
            app(CreatePage::class)->execute(app(PageDefinitionRegistry::class)->default(), 'Home');

            throw new RuntimeException('rolled back');
        });
    } catch (RuntimeException) {
    }

    Event::assertNotDispatched(PageCreated::class);
    expect(Page::count())->toBe(0);
});
