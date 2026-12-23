<div>
    <div class="inlay-topbar">
        <div>
            <h1>{{ __('inlay::admin.pages.heading') }}</h1>
            <x-inlay::intro :text="__('inlay::admin.pages.intro')" />
        </div>
        <div class="inlay-topbar__actions">
            <a href="{{ \WeArePixel\Inlay\Facades\Inlay::adminUrl('pages.create') }}" class="inlay-button inlay-button--primary" data-test="new-page"><x-inlay::icon name="plus" :size="14" /> {{ __('inlay::admin.pages.new_page') }}</a>
        </div>
    </div>

    <div class="inlay-page">
        <div class="inlay-search">
            <x-inlay::icon name="search" :size="16" />
            <input
                type="search"
                wire:model.live.debounce.300ms="search"
                maxlength="255"
                placeholder="{{ __('inlay::admin.pages.search_placeholder') }}"
                aria-label="{{ __('inlay::admin.pages.search_label') }}"
                class="inlay-input"
                data-test="page-search"
            >
        </div>

        <div class="inlay-tabs" role="tablist" aria-label="{{ __('inlay::admin.pages.filter_label') }}">
            @foreach (['all', 'draft', 'published'] as $status)
                <button
                    type="button"
                    role="tab"
                    wire:click="filterByStatus(@js($status))"
                    @class(['inlay-tabs__tab', 'is-active' => $statusFilter === $status])
                    aria-selected="{{ $statusFilter === $status ? 'true' : 'false' }}"
                    data-test="filter-{{ $status }}"
                >{{ __('inlay::admin.pages.filter_'.$status) }}</button>
            @endforeach
        </div>

        @if ($pages->isEmpty())
            <p class="inlay-empty-state">
                @if ($search !== '' || $statusFilter !== 'all')
                    {{ __('inlay::admin.pages.empty_filtered') }}
                @else
                    {{ __('inlay::admin.pages.empty') }}
                @endif
            </p>
        @else
            <div class="inlay-table-wrap" wire:loading.class="is-loading" wire:target="search, filterByStatus, delete, nextPage, previousPage">
            <table class="inlay-table">
                <caption class="inlay-sr-only">{{ __('inlay::admin.pages.heading') }}</caption>
                <thead>
                    <tr>
                        <th scope="col">{{ __('inlay::admin.pages.column_title') }}</th>
                        <th scope="col">{{ __('inlay::admin.pages.column_status') }}</th>
                        <th scope="col">{{ __('inlay::admin.pages.column_updated') }}</th>
                        <th scope="col"><span class="inlay-sr-only">{{ __('inlay::admin.pages.column_actions') }}</span></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pages as $page)
                        <tr wire:key="page-{{ $page->id }}">
                            <td>
                                <a href="{{ \WeArePixel\Inlay\Facades\Inlay::adminUrl('pages.edit', $page) }}" class="inlay-table__title">{{ $page->title }}</a>
                                <div class="inlay-table__slug">
                                    @if ($this->url($page) !== null)
                                        {{ $this->url($page) }}
                                    @else
                                        <span style="opacity: 0.6;">{{ __('inlay::admin.pages.no_public_path') }}</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="inlay-table__status">
                                    <span class="inlay-badge inlay-badge--{{ $page->status->value }}">{{ __('inlay::admin.status.'.$page->status->value) }}</span>
                                    @if ($page->is_homepage)
                                        <span class="inlay-badge inlay-badge--homepage">{{ __('inlay::admin.pages.homepage_badge') }}</span>
                                    @endif
                                    @if ($takenBy = $this->routeConflict($page))
                                        <span class="inlay-badge inlay-badge--hidden" title="{{ __('inlay::admin.pages.route_conflict_title', ['route' => ucfirst($takenBy)]) }}" data-test="route-conflict-{{ $page->id }}">{{ __('inlay::admin.pages.hidden_by_route') }}</span>
                                    @endif
                                </div>
                            </td>
                            <td class="inlay-table__updated"><span class="inlay-table__stacked-label">{{ __('inlay::admin.pages.column_updated') }}</span> <time datetime="{{ $page->updated_at?->toIso8601String() }}" title="{{ $this->displayTime($page->updated_at) }}">{{ $this->displayDate($page->updated_at) }}</time></td>
                            <td>
                                <div class="inlay-table__actions">
                                    <a href="{{ \WeArePixel\Inlay\Facades\Inlay::adminUrl('pages.edit', $page) }}" class="inlay-button inlay-button--small"><x-inlay::icon name="pencil" :size="14" /> {{ __('inlay::admin.pages.edit') }} <span class="inlay-sr-only">{{ $page->title }}</span></a>
                                    <button
                                        type="button"
                                        x-data
                                        x-on:click="$dispatch('inlay-confirm', { name: 'delete-page', title: @js($page->title), isHomepage: @js($page->is_homepage), action: () => $wire.delete({{ $page->id }}) })"
                                        class="inlay-icon-button inlay-icon-button--danger"
                                        aria-label="{{ __('inlay::admin.pages.delete_label', ['page' => $page->title]) }}"
                                        data-test="delete-page-{{ $page->id }}"
                                    ><x-inlay::icon name="trash" :size="16" /></button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            </div>

            {{ $pages->links('inlay::pagination') }}
        @endif
    </div>

    <x-inlay::confirm name="delete-page" :title="__('inlay::admin.pages.delete_title')" :confirm="__('inlay::admin.pages.delete_accept')" danger>
        <p><strong x-text="item.title"></strong></p>
        <p>{{ __('inlay::admin.pages.delete_body') }}</p>
        <p x-show="item.isHomepage">{{ __('inlay::admin.pages.delete_homepage') }}</p>
    </x-inlay::confirm>
</div>
