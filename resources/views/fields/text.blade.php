@include('inlay::fields.partials.label', ['field' => $field, 'labelFor' => $modelPath])
<div class="inlay-field">
    <input type="text" id="{{ $modelPath }}" wire:model.live.debounce.400ms="{{ $modelPath }}" class="inlay-input" data-test="setting-{{ $field->name }}" @if ($field->maxLength) maxlength="{{ $field->maxLength }}" @endif>
    @include('inlay::fields.partials.footer', ['field' => $field, 'modelPath' => $modelPath, 'editingProps' => $editingProps])
</div>
