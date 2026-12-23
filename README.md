# Laravel Inlay

[![Tests](https://img.shields.io/github/actions/workflow/status/wearepixel/laravel-inlay/tests.yml?label=tests)](https://github.com/wearepixel/laravel-inlay/actions/workflows/tests.yml)

Let clients edit their Laravel site without letting them break it.

You build the sections of a page in Blade, with your own CSS. The people who run the site arrange those sections, change the content, preview the real page and publish it. Every published version is kept, and can be restored.

![The page editor: a list of sections and their settings beside a live preview of the page](.github/editor.png)

Full documentation is at [wearepixel.com.au/docs/laravel-inlay](https://wearepixel.com.au/docs/laravel-inlay).

## How it works

Declare what an editor can change at the top of an ordinary Blade file:

```blade
{{-- resources/views/inlay/sections/feature.blade.php --}}
<?php

use WeArePixel\Inlay\Schema\Settings;
use WeArePixel\Inlay\SingleFile\Section;

section(
    Section::make('feature')
        ->name('Feature')
        ->settings(Settings::make()
            ->text('heading')->label('Heading')->default('Why it matters')
            ->richtext('body')->label('Body')->default('<p>Start here.</p>'))
);
?>
<section class="py-24">
    <h2 class="text-4xl font-semibold">{{ $heading }}</h2>
    {!! $body !!}
</section>
```

"Feature" is now in the section picker. An editor can add it to any page and change its heading and body, and nothing else about it.

## Is it for you?

Use it when you have a Laravel app with a designed frontend, and someone who is not a developer needs to change its pages.

- It works in an app you already have. There is no theme, and it adds no CSS or JavaScript to your public pages.
- It does not generate markup. The HTML is yours, so an editor cannot break the layout.
- The admin runs on Livewire and can sit inside your own admin layout. Published pages do not need Livewire.

It is not a full CMS. It has no media library, menu builder, scheduled publishing or translated content. If your admin is built in Filament, a page builder made for Filament may suit you better.

> Laravel Inlay is pre-1.0 and its API can still change.

## Requirements

- PHP 8.3+
- Laravel 12 or 13
- Livewire 4, for the admin

## Installation

```bash
composer require wearepixel/laravel-inlay "livewire/livewire:^4.0"
php artisan inlay:install
npm run build
php artisan inlay:doctor
```

`inlay:install` detects your stack, wires the routes, views and admin guard, and can copy a starter kit of sections in Tailwind, Bootstrap or plain CSS. Then visit `/inlay/pages`.

If your users have UUID or ULID keys, set `INLAY_USER_KEY_TYPE` to `uuid` or `ulid` in `.env` before you run `inlay:install`. It sizes the columns that record who published a page, and changing it after the migrations have run does nothing.

To turn a page you already have into editable sections:

```bash
php artisan inlay:import resources/views/about.blade.php
```

## Development setup

```bash
git clone https://github.com/wearepixel/laravel-inlay.git
cd laravel-inlay
composer install
```

Browser tests additionally need Node and Playwright's browser binary:

```bash
npm install
npx playwright install chromium
```

## Running tests

```bash
composer test              # the full Pest suite (Feature + Unit)
composer test:browser      # real-browser tests (tests/Browser) - slower, needs Playwright
composer test:no-livewire  # installs the package into a Livewire-free host and proves it boots and renders
composer analyse           # PHPStan/Larastan, level 6
composer format            # Laravel Pint
```

`composer test:no-livewire` covers what the Pest suite structurally cannot: Livewire is a `require-dev` dependency here, so `class_exists(Livewire\Livewire::class)` is always true and an eager reference to a Livewire class outside the admin path stays invisible. It builds a throwaway host in `fixtures/no-livewire/` that genuinely has no Livewire, then asserts the provider boots, a page publishes and renders, and `Inlay::adminRoutes()` throws without half-registering itself.

## Building admin assets

Sites that install Inlay never build anything: the package serves its own CSS and JavaScript from `resources/dist`.

`inlay.css` and `inlay.js` are written by hand. `inlay-rich-text.js` is the exception. It is [Tiptap](https://tiptap.dev), bundled from `resources/js/rich-text.js`. After changing that file, rebuild it and commit the result. CI fails if they do not match.

```bash
npm install
npm run build
```

## License

The MIT License (MIT). See [LICENSE](LICENSE).
