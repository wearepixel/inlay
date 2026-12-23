<div class="inlay-field">
    <label class="inlay-field__label" for="page-definition">{{ __('inlay::admin.page_fields.page_type') }}</label>
    <select id="page-definition" wire:model="definitionHandle" class="inlay-select" aria-describedby="page-definition-hint" data-test="page-definition">
        @foreach ($this->definitions as $definition)
            <option value="{{ $definition->handle }}">{{ $definition->label }}</option>
        @endforeach
    </select>
    <p id="page-definition-hint" class="inlay-field__help">{{ __('inlay::admin.create.page_type_help') }}</p>
</div>
