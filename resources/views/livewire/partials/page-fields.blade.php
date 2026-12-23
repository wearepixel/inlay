{{-- Expects $id (the prefix of every field's id), $models (field => component property), $address (the notice under the path) $pageType (a view for the page type, or null) and, on a page that opens on this form, $autofocus --}}
@php
    $describedBy = fn (string $field): string => "{$id}-{$field}-hint".($errors->has($models[$field]) ? " {$id}-{$field}-error" : '');
@endphp
<div class="inlay-field">
    <label class="inlay-field__label" for="{{ $id }}-title">{{ __('inlay::admin.page_fields.title') }}</label>
    <input id="{{ $id }}-title" type="text" wire:model="{{ $models['title'] }}" maxlength="255" class="inlay-input" @if ($autofocus ?? false) autofocus @endif @error($models['title']) aria-invalid="true" aria-describedby="{{ $id }}-title-error" @enderror data-test="{{ $id }}-title">
    @error($models['title']) <p id="{{ $id }}-title-error" class="inlay-field__error">{{ $message }}</p> @enderror
</div>

@includeWhen($pageType !== null, $pageType)

<div class="inlay-field">
    <label class="inlay-field__label" for="{{ $id }}-path">{{ __('inlay::admin.page_fields.public_path') }}</label>
    <input id="{{ $id }}-path" type="text" wire:model.live.debounce.300ms="{{ $models['path'] }}" maxlength="255" class="inlay-input" placeholder="{{ __('inlay::admin.page_fields.path_placeholder') }}" aria-describedby="{{ $describedBy('path') }}" @error($models['path']) aria-invalid="true" @enderror data-test="{{ $id }}-path">
    <p id="{{ $id }}-path-hint" class="inlay-field__help">{{ __('inlay::admin.page_fields.path_help') }} {{ $address }}</p>
    @error($models['path']) <p id="{{ $id }}-path-error" class="inlay-field__error">{{ $message }}</p> @enderror
</div>

<div class="inlay-field">
    <label class="inlay-checkbox-row">
        <input type="checkbox" wire:model.live="{{ $models['homepage'] }}" aria-describedby="{{ $id }}-is-homepage-hint" data-test="{{ $id }}-is-homepage">
        {{ __('inlay::admin.page_fields.set_as_homepage') }}
    </label>
    <p id="{{ $id }}-is-homepage-hint" class="inlay-field__help">{{ __('inlay::admin.page_fields.homepage_help') }}</p>
</div>

<div class="inlay-field">
    <label class="inlay-field__label" for="{{ $id }}-meta-title">{{ __('inlay::admin.page_fields.meta_title') }}</label>
    <input id="{{ $id }}-meta-title" type="text" wire:model="{{ $models['meta-title'] }}" maxlength="255" class="inlay-input" aria-describedby="{{ $describedBy('meta-title') }}" @error($models['meta-title']) aria-invalid="true" @enderror data-test="{{ $id }}-meta-title">
    <p id="{{ $id }}-meta-title-hint" class="inlay-field__help">{{ __('inlay::admin.page_fields.meta_title_help') }}</p>
    @error($models['meta-title']) <p id="{{ $id }}-meta-title-error" class="inlay-field__error">{{ $message }}</p> @enderror
</div>

<div class="inlay-field">
    <label class="inlay-field__label" for="{{ $id }}-meta-description">{{ __('inlay::admin.page_fields.meta_description') }}</label>
    <textarea id="{{ $id }}-meta-description" wire:model="{{ $models['meta-description'] }}" maxlength="2000" rows="3" class="inlay-textarea" aria-describedby="{{ $describedBy('meta-description') }}" @error($models['meta-description']) aria-invalid="true" @enderror data-test="{{ $id }}-meta-description"></textarea>
    <p id="{{ $id }}-meta-description-hint" class="inlay-field__help">{{ __('inlay::admin.page_fields.meta_description_help') }}</p>
    @error($models['meta-description']) <p id="{{ $id }}-meta-description-error" class="inlay-field__error">{{ $message }}</p> @enderror
</div>
