@include('inlay::fields.partials.label', ['field' => $field])
<div class="inlay-field">
    <div
        wire:ignore
        x-data="inlayRichText(@js([
            'src' => route('inlay.admin.assets.rich-text').'?v='.\WeArePixel\Inlay\InlayManager::assetVersion('inlay-rich-text.js'),
            'path' => $modelPath,
            'label' => $field->displayLabel(),
            'name' => $field->name,
        ]))"
        x-on:focusout="save()"
        class="inlay-rich-text"
    >
        <template x-if="failed">
            <textarea wire:model.live.debounce.400ms="{{ $modelPath }}" rows="8" class="inlay-textarea" aria-label="{{ $field->displayLabel() }}"></textarea>
        </template>

        <div x-show="! failed" class="inlay-rich-text__box">
            <div class="inlay-rich-text__toolbar" role="toolbar" aria-label="{{ __('inlay::admin.rich_text.toolbar', ['field' => $field->displayLabel()]) }}">
                <select class="inlay-rich-text__style" aria-label="{{ __('inlay::admin.rich_text.style') }}" :value="active.block" x-on:change="run('setBlock', Number($event.target.value))" data-test="rich-text-style">
                    <option value="0">{{ __('inlay::admin.rich_text.paragraph') }}</option>
                    @foreach ([2, 3, 4] as $level)
                        <option value="{{ $level }}">{{ __('inlay::admin.rich_text.heading_'.$level) }}</option>
                    @endforeach
                </select>
                @foreach (['bold' => 'bold', 'italic' => 'italic', 'underline' => 'underline', 'bulletList' => 'list', 'orderedList' => 'list-ordered', 'blockquote' => 'quote'] as $mark => $icon)
                    <button type="button" class="inlay-icon-button" :class="active.{{ $mark }} && 'is-active'" :aria-pressed="(active.{{ $mark }} ?? false).toString()" x-on:mousedown.prevent x-on:click="run('toggle', @js($mark))" title="{{ __('inlay::admin.rich_text.'.\Illuminate\Support\Str::snake($mark)) }}" aria-label="{{ __('inlay::admin.rich_text.'.\Illuminate\Support\Str::snake($mark)) }}" data-test="rich-text-{{ $icon }}"><x-inlay::icon :name="$icon" :size="16" /></button>
                @endforeach
                <button type="button" class="inlay-icon-button" :class="active.link && 'is-active'" :aria-pressed="(active.link ?? false).toString()" :aria-expanded="linking.toString()" x-on:mousedown.prevent x-on:click="linking ? closeLink() : openLink()" title="{{ __('inlay::admin.rich_text.link') }}" aria-label="{{ __('inlay::admin.rich_text.link') }}" data-test="rich-text-link"><x-inlay::icon name="link" :size="16" /></button>
                <button type="button" class="inlay-icon-button" :disabled="! active.canUndo" x-on:mousedown.prevent x-on:click="run('undo')" title="{{ __('inlay::admin.rich_text.undo') }}" aria-label="{{ __('inlay::admin.rich_text.undo') }}"><x-inlay::icon name="undo" :size="16" /></button>
                <button type="button" class="inlay-icon-button" :disabled="! active.canRedo" x-on:mousedown.prevent x-on:click="run('redo')" title="{{ __('inlay::admin.rich_text.redo') }}" aria-label="{{ __('inlay::admin.rich_text.redo') }}"><x-inlay::icon name="redo" :size="16" /></button>
            </div>

            <div x-show="linking" x-cloak class="inlay-rich-text__link" x-on:keydown.escape.stop.prevent="closeLink()">
                <input type="text" inputmode="url" x-ref="url" x-model="linkUrl" x-on:keydown.enter.prevent="applyLink()" class="inlay-input" placeholder="{{ __('inlay::admin.fields.link_url_placeholder') }}" aria-label="{{ __('inlay::admin.fields.link_url_label') }}" :aria-invalid="linkInvalid.toString()" data-test="rich-text-url">
                <label class="inlay-checkbox-row"><input type="checkbox" x-model="linkNewTab"> {{ __('inlay::admin.fields.open_in_new_tab') }}</label>
                <p x-show="linkInvalid" class="inlay-field__error" role="alert">{{ __('inlay::admin.rich_text.link_invalid') }}</p>
                <div class="inlay-rich-text__link-actions">
                    <button type="button" class="inlay-button inlay-button--small inlay-button--primary" x-on:click="applyLink()" data-test="rich-text-apply-link">{{ __('inlay::admin.rich_text.apply_link') }}</button>
                    <button type="button" class="inlay-button inlay-button--small" x-show="active.link" x-on:click="removeLink()" data-test="rich-text-remove-link">{{ __('inlay::admin.fields.remove_link') }}</button>
                </div>
            </div>

            <div x-ref="content" class="inlay-rich-text__content"></div>
        </div>
    </div>
    @include('inlay::fields.partials.footer', ['field' => $field, 'modelPath' => $modelPath, 'editingProps' => $editingProps])
</div>
