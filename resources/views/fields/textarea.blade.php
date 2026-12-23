@include('inlay::fields.partials.label', ['field' => $field, 'labelFor' => $modelPath])
<div class="inlay-field">
    <textarea id="{{ $modelPath }}" wire:model.live.debounce.400ms="{{ $modelPath }}" rows="4" class="inlay-textarea" data-test="setting-{{ $field->name }}"></textarea>
    @include('inlay::fields.partials.footer', ['field' => $field, 'modelPath' => $modelPath, 'editingProps' => $editingProps])
</div>
