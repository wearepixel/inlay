{{-- Expects $field (a Link Setting), $modelPath and $linkName (which link this is, for screen readers) --}}
<div class="inlay-link-row">
    <input type="text" placeholder="{{ __('inlay::admin.fields.link_label_placeholder') }}" aria-label="{{ __('inlay::admin.fields.link_label_placeholder') }}: {{ $linkName }}" wire:model.live.debounce.400ms="{{ $modelPath }}.label" class="inlay-input" data-test="setting-{{ $field->name }}-label">
    <input type="text" inputmode="url" placeholder="{{ __('inlay::admin.fields.link_url_placeholder') }}" aria-label="{{ __('inlay::admin.fields.link_url_label') }}: {{ $linkName }}" wire:model.live.debounce.400ms="{{ $modelPath }}.url" class="inlay-input" data-test="setting-{{ $field->name }}-url">
    <label class="inlay-checkbox-row">
        <input type="checkbox" aria-label="{{ __('inlay::admin.fields.new_tab') }}: {{ $linkName }}" wire:model.live="{{ $modelPath }}.openInNewTab" data-test="setting-{{ $field->name }}-new-tab">
        {{ __('inlay::admin.fields.new_tab') }}
    </label>
    @if ($field->help)
        <p class="inlay-field__help">{{ $field->help }}</p>
    @endif
</div>
