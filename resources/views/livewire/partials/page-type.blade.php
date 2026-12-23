<div class="inlay-field">
    <span class="inlay-field__label">{{ __('inlay::admin.page_fields.page_type') }}</span>
    @if ($pageDefinition)
        <p class="inlay-field__value" data-test="page-settings-definition">{{ $pageDefinition->label }}</p>
        <p class="inlay-field__help">{{ $pageDefinition->description ?: __('inlay::admin.page_settings.page_type_help') }}</p>
    @else
        <p class="inlay-field__error" data-test="page-settings-definition-unresolved">{{ __('inlay::admin.page_settings.type_unresolved') }}</p>
    @endif
</div>
