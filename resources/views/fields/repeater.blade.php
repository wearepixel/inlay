@use('Illuminate\Support\Str')
@use('WeArePixel\Inlay\Facades\Inlay')
@use('WeArePixel\Inlay\Schema\FieldType')
@php
    $repeaterPath = Str::after($modelPath, 'editingProps.');
    $repeaterItems = array_values(data_get($editingProps, $repeaterPath) ?? []);
    $itemFields = $field->itemSchema->fields();
    $isLinkList = count($itemFields) === 1 && $itemFields[0]->type === FieldType::Link && Inlay::fieldView(FieldType::Link) === 'inlay::fields.link';
@endphp
<div @class(['inlay-repeater', 'inlay-link-list' => $isLinkList]) data-test="repeater-{{ $field->name }}">
    @include('inlay::fields.partials.label', ['field' => $field, 'labelFor' => null])

    @foreach ($repeaterItems as $index => $item)
        @php $itemName = $field->displayLabel().' '.($index + 1); @endphp
        <div class="inlay-repeater__item" role="group" aria-label="{{ $itemName }}" wire:key="repeater-{{ $repeaterPath }}-{{ $index }}">
            @if ($isLinkList)
                @include('inlay::fields.partials.link-row', ['field' => $itemFields[0], 'modelPath' => "{$modelPath}.{$index}.{$itemFields[0]->name}"])
            @else
                @foreach ($itemFields as $subField)
                    @continue(! $subField->isVisible($item))
                    @include(Inlay::fieldView($subField->type), [
                        'field' => $subField,
                        'modelPath' => "{$modelPath}.{$index}.{$subField->name}",
                    ])
                @endforeach
            @endif
            <button type="button" wire:click="removeRepeaterItem(@js($repeaterPath), @js($index))" class="inlay-icon-button inlay-icon-button--danger inlay-repeater__remove" title="{{ __('inlay::admin.common.remove') }}" aria-label="{{ __('inlay::admin.fields.remove_item', ['item' => $itemName]) }}" data-test="remove-item-{{ $field->name }}-{{ $index }}"><x-inlay::icon name="trash" :size="16" /></button>
        </div>
    @endforeach

    <button type="button" wire:click="addRepeaterItem(@js($repeaterPath))" class="inlay-button inlay-button--small" data-test="add-item-{{ $field->name }}"><x-inlay::icon name="plus" :size="14" /> {{ __($isLinkList ? 'inlay::admin.fields.add_link' : 'inlay::admin.fields.add_item') }}</button>

    @if ($field->help)
        <p class="inlay-field__help">{{ $field->help }}</p>
    @endif
</div>
