<?php

declare(strict_types=1);

use WeArePixel\Inlay\Facades\Inlay;
use WeArePixel\Inlay\Models\SiteSetting;
use WeArePixel\Inlay\Schema\Settings;

const EDITOR = '[data-test="setting-note"]';

beforeEach(function () {
    Inlay::siteSettings('footer', Settings::make()
        ->richtext('note')
        ->repeater('answers', Settings::make()->richtext('answer')), label: 'Footer');
});

function storedFooter(string $field): mixed
{
    return SiteSetting::where('handle', 'footer')->first()?->values[$field] ?? null;
}

it('saves formatted text as plain, clean HTML', function () {
    $page = visit('/inlay/settings/footer');

    $page->click(EDITOR)
        ->click('@rich-text-bold')
        ->typeSlowly(EDITOR, 'Open')
        ->click('@rich-text-bold')
        ->click('@rich-text-list')
        ->wait(1)
        ->assertNoJavaScriptErrors();

    expect(storedFooter('note'))->toBe('<ul><li><strong>Open</strong></li></ul>');
});

it('leaves stored text alone until it is edited', function () {
    $stored = '<p>Call <a href="tel:&#43;61730000000" rel="noopener noreferrer">us</a></p><ul><li>One</li></ul>';
    SiteSetting::create(['handle' => 'footer', 'values' => ['note' => $stored]]);

    visit('/inlay/settings/footer')
        ->assertSeeIn(EDITOR, 'Call us')
        ->click(EDITOR)
        ->click('Site settings')
        ->wait(1);

    expect(storedFooter('note'))->toBe($stored)
        ->and(SiteSetting::sole()->updated_at->equalTo(SiteSetting::sole()->created_at))->toBeTrue();
});

it('completes a typed web address and refuses a script', function () {
    $page = visit('/inlay/settings/footer');

    $page->click(EDITOR)
        ->click('@rich-text-link')
        ->fill('@rich-text-url', 'javascript:alert(1)')
        ->click('@rich-text-apply-link')
        ->assertSee('Enter a web address');

    expect(storedFooter('note'))->toBeNull();

    $page->fill('@rich-text-url', 'example.com/menu')
        ->click('@rich-text-apply-link')
        ->wait(1);

    expect(storedFooter('note'))->toContain('href="https://example.com/menu"')->toContain('>example.com/menu</a>');
});

it('shows the right text after an item above it is removed', function () {
    SiteSetting::create(['handle' => 'footer', 'values' => ['answers' => [
        ['answer' => '<p>First answer</p>'],
        ['answer' => '<p>Second answer</p>'],
    ]]]);

    visit('/inlay/settings/footer')
        ->assertSee('First answer')
        ->click('@remove-item-answers-0')
        ->wait(1)
        ->assertSee('Second answer')
        ->assertDontSee('First answer')
        ->assertNoJavaScriptErrors();

    expect(storedFooter('answers'))->toBe([['answer' => '<p>Second answer</p>']]);
});
