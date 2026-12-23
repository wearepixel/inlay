<div
    x-data="{ message: '', timer: null }"
    x-on:setting-saved.window="message = @js(__('inlay::admin.common.saved')); clearTimeout(timer); timer = setTimeout(() => message = '', 1200)"
>
    <div class="inlay-topbar">
        <div>
            <h1>{{ __('inlay::admin.settings.heading') }}</h1>
            <x-inlay::intro :text="__('inlay::admin.settings.intro')" />
        </div>
        <div class="inlay-topbar__actions">
            <span wire:loading.delay wire:target="editingProps, imageUploads, addRepeaterItem, removeRepeaterItem, clearField" class="inlay-status inlay-status--saving">{{ __('inlay::admin.common.saving') }}</span>
            <span x-show="message" x-cloak x-text="message" x-transition.opacity class="inlay-status inlay-status--success" role="status" aria-live="polite"></span>
        </div>
    </div>

    <div class="inlay-page">
        @if ($current === null)
            <p class="inlay-inspector__empty">{{ __('inlay::admin.settings.empty') }}</p>
        @else
            @if (count($groups) > 1)
                <div class="inlay-tabs" role="tablist" aria-label="{{ __('inlay::admin.settings.heading') }}">
                    @foreach ($groups as $handle => $group)
                        <button
                            type="button"
                            role="tab"
                            wire:click="selectGroup(@js($handle))"
                            class="inlay-tabs__tab {{ $handle === $current->handle ? 'is-active' : '' }}"
                            aria-selected="{{ $handle === $current->handle ? 'true' : 'false' }}"
                            data-test="settings-group-{{ $handle }}"
                        >{{ $group->label }}</button>
                    @endforeach
                </div>
            @endif

            <section class="inlay-panel" wire:key="settings-{{ $current->handle }}" data-test="settings-panel">
                <div class="inlay-panel__header">
                    <h2 class="inlay-panel__title">{{ $current->label }}</h2>
                </div>
                @foreach ($fieldGroups as $label => $groupFields)
                    <div class="inlay-field-grid">
                        @if ($label !== '')
                            <h3 class="inlay-panel__heading">{{ $label }}</h3>
                        @endif
                        @foreach ($groupFields as $field)
                            <div
                                wire:key="field-{{ $current->handle }}-{{ $field->name }}"
                                @class(['inlay-field-grid__full' => ! in_array($field->name, $pairedFields, true)])
                                @if ($field->visibilityExpression()) x-data x-show="{{ $field->visibilityExpression() }}" x-cloak x-transition @endif
                            >
                                @include(\WeArePixel\Inlay\Facades\Inlay::fieldView($field->type), [
                                    'field' => $field,
                                    'modelPath' => "editingProps.{$field->name}",
                                ])
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </section>
        @endif
    </div>
</div>
