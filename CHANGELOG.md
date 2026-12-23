# Changelog

## Unreleased

- Renamed the package from `wearepixel/inlay` to `wearepixel/laravel-inlay`. The `WeArePixel\Inlay` namespace, the `inlay` config and the `inlay:*` commands are unchanged.
- Now requires PHP 8.3+ and Laravel 12 or 13.
- Added `inlay.user_key_type`, so apps whose users have UUID, ULID or string keys can record who published a page or authored a section.
