{{-- Expects $field (Setting), and $labelFor (the id of the one control it names) where there is one --}}
<div class="inlay-field__label-row">
    @isset ($labelFor)
        <label class="inlay-field__label" for="{{ $labelFor }}">{{ $field->displayLabel() }}</label>
    @else
        <span class="inlay-field__label">{{ $field->displayLabel() }}</span>
    @endisset
    @if ($field->required)
        <span class="inlay-required-indicator" aria-hidden="true">*</span>
    @endif
    @if ($field->badge)
        <span class="inlay-badge inlay-badge--field">{{ $field->badge }}</span>
    @endif
</div>
