{{-- Livewire actions, not links: after an update the paginator builds its links from Livewire's own endpoint, which cannot be opened, and they would drop the search and filter. --}}
@if ($paginator->hasPages())
    <nav class="inlay-pagination" aria-label="{{ __('inlay::admin.pagination.label') }}">
        <p class="inlay-pagination__count" aria-live="polite">{{ __('inlay::admin.pagination.showing', ['first' => $paginator->firstItem(), 'last' => $paginator->lastItem(), 'total' => $paginator->total()]) }}</p>
        <div class="inlay-pagination__actions">
            <button type="button" class="inlay-button" wire:click="previousPage(@js($paginator->getPageName()))" wire:loading.attr="disabled" @disabled($paginator->onFirstPage()) data-test="pagination-previous">{{ __('inlay::admin.pagination.previous') }}</button>
            <span aria-current="page">{{ __('inlay::admin.pagination.page', ['page' => $paginator->currentPage(), 'last' => $paginator->lastPage()]) }}</span>
            <button type="button" class="inlay-button" wire:click="nextPage(@js($paginator->getPageName()))" wire:loading.attr="disabled" @disabled(! $paginator->hasMorePages()) data-test="pagination-next">{{ __('inlay::admin.pagination.next') }}</button>
        </div>
    </nav>
@endif
