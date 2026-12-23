@use('Illuminate\Support\HtmlString')
@use('WeArePixel\Inlay\Facades\Inlay')
<div>
    <div class="inlay-topbar inlay-topbar--sticky">
        <div>
            <a href="{{ Inlay::adminUrl('pages.index') }}" class="inlay-back-link"><x-inlay::icon name="arrow-left" :size="14" /> {{ __('inlay::admin.editor.all_pages') }}</a>
            <h1>{{ __('inlay::admin.create.heading') }}</h1>
            <x-inlay::intro :text="__('inlay::admin.create.intro')" />
        </div>
        <div class="inlay-topbar__actions">
            <a href="{{ Inlay::adminUrl('pages.index') }}" class="inlay-button">{{ __('inlay::admin.common.cancel') }}</a>
            <button type="submit" form="page-create-form" class="inlay-button inlay-button--primary" wire:loading.attr="disabled" wire:target="save" data-test="save-page">{{ __('inlay::admin.create.submit') }}</button>
        </div>
    </div>

    <form id="page-create-form" class="inlay-page" wire:submit="save" novalidate>
        <section class="inlay-panel inlay-panel--narrow">
            @include('inlay::livewire.partials.panel-header', ['heading' => __('inlay::admin.page_settings.heading'), 'intro' => __('inlay::admin.page_settings.intro')])
            @include('inlay::livewire.partials.page-fields', [
                'id' => 'page',
                'autofocus' => true,
                'models' => ['title' => 'title', 'path' => 'path', 'homepage' => 'isHomepage', 'meta-title' => 'metaTitle', 'meta-description' => 'metaDescription'],
                'pageType' => count($this->definitions) > 1 ? 'inlay::livewire.partials.page-type-select' : null,
                'address' => $this->effectiveUrl
                    ? new HtmlString(__('inlay::admin.create.will_publish_at', ['url' => '<code data-test="effective-url">'.e($this->effectiveUrl).'</code>']))
                    : '',
            ])

            @if ($this->routeConflict)
                @include('inlay::livewire.partials.route-conflict', ['url' => $this->effectiveUrl, 'takenBy' => $this->routeConflict])
            @endif
        </section>
    </form>
</div>
