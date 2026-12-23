{{-- Expects $field (a Link Setting) and $modelPath. The list's own remove button deletes the row, so there is no separate "remove link". --}}
<div class="inlay-link-row">
    <input type="text" placeholder="{{ __('inlay::admin.fields.link_label_placeholder') }}" aria-label="{{ __('inlay::admin.fields.link_label_placeholder') }}" wire:model.live.debounce.400ms="{{ $modelPath }}.label" class="inlay-input" data-test="setting-{{ $field->name }}-label">
    <input type="text" inputmode="url" placeholder="{{ __('inlay::admin.fields.link_url_placeholder') }}" aria-label="{{ __('inlay::admin.fields.link_url_label') }}" wire:model.live.debounce.400ms="{{ $modelPath }}.url" class="inlay-input" data-test="setting-{{ $field->name }}-url">
    <label class="inlay-checkbox-row">
        <input type="checkbox" wire:model.live="{{ $modelPath }}.openInNewTab" data-test="setting-{{ $field->name }}-new-tab">
        {{ __('inlay::admin.fields.new_tab') }}
    </label>
    @if ($field->help)
        <p class="inlay-field__help">{{ $field->help }}</p>
    @endif
</div>
