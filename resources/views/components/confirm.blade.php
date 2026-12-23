@props(['name', 'title', 'confirm', 'danger' => false])
{{-- wire:ignore.self stops a Livewire render from removing the browser's own "open" attribute. --}}
<dialog
    x-data="inlayConfirm(@js($name))"
    x-on:inlay-confirm.window="ask($event.detail)"
    x-on:cancel="busy && $event.preventDefault()"
    x-on:keydown.stop="busy && $event.key === 'Escape' && $event.preventDefault()"
    class="inlay-dialog"
    aria-labelledby="inlay-dialog-{{ $name }}"
    data-test="confirm-{{ $name }}"
    wire:ignore.self
>
    <h2 id="inlay-dialog-{{ $name }}" class="inlay-dialog__title">{{ $title }}</h2>
    <div class="inlay-dialog__body">{{ $slot }}</div>
    <div class="inlay-dialog__actions">
        <button type="button" class="inlay-button" :disabled="busy" x-on:click="$root.close()" data-test="confirm-cancel">{{ __('inlay::admin.common.cancel') }}</button>
        <button
            type="button"
            @class(['inlay-button', 'inlay-button--primary' => ! $danger, 'inlay-button--danger-solid' => $danger])
            :disabled="busy"
            x-on:click="run()"
            data-test="confirm-accept"
        >{{ $confirm }}</button>
    </div>
</dialog>
