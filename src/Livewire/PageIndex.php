<?php

declare(strict_types=1);

namespace WeArePixel\Inlay\Livewire;

use Illuminate\Contracts\View\View;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Component;
use Livewire\WithPagination;
use WeArePixel\Inlay\Actions\DeletePage;
use WeArePixel\Inlay\Enums\PageStatus;
use WeArePixel\Inlay\InlayManager;
use WeArePixel\Inlay\Livewire\Concerns\InlayAdminComponent;
use WeArePixel\Inlay\Models\Page;
use WeArePixel\Inlay\Pages\RouteConflicts;

final class PageIndex extends Component
{
    use InlayAdminComponent;
    use WithPagination;

    public string $search = '';

    /**
     * 'all', or a WeArePixel\Inlay\Enums\PageStatus::value ('draft',
     * 'published') - a plain string rather than a nullable PageStatus so
     * "all" has a real, bindable value for the filter tabs to compare
     * against, instead of overloading null to mean it.
     */
    public string $statusFilter = 'all';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function filterByStatus(string $status): void
    {
        $this->statusFilter = $status;
        $this->resetPage();
    }

    public function url(Page $page): ?string
    {
        return app(InlayManager::class)->url($page);
    }

    public function routeConflict(Page $page): ?string
    {
        return app(RouteConflicts::class)->routeTaking($this->url($page));
    }

    public function delete(int $pageId): void
    {
        $page = Page::find($pageId);

        if ($page === null) {
            return;
        }

        app(InlayManager::class)->authorizeAdmin($page);

        app(DeletePage::class)->execute($page, auth()->id());

        $lastPage = $this->pages()->lastPage();

        if ($this->getPage() > $lastPage) {
            $this->setPage($lastPage);
        }
    }

    public function render(): View
    {
        return $this->adminView('inlay::livewire.page-index', __('inlay::admin.titles.pages'), [
            'pages' => $this->pages(),
        ]);
    }

    /**
     * @return LengthAwarePaginator<int, Page>
     */
    private function pages(): LengthAwarePaginator
    {
        return Page::query()
            ->when($this->search !== '', fn ($query) => $query->where('title', 'like', "%{$this->search}%"))
            ->when(
                PageStatus::tryFrom($this->statusFilter),
                fn ($query, PageStatus $status) => $query->where('status', $status),
            )
            ->latest('updated_at')
            ->paginate(20);
    }
}
