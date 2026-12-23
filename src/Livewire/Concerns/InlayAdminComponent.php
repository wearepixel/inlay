<?php

declare(strict_types=1);

namespace WeArePixel\Inlay\Livewire\Concerns;

use Carbon\CarbonInterface;
use Illuminate\Contracts\View\View;
use WeArePixel\Inlay\InlayManager;
use WeArePixel\Inlay\Models\Page;

trait InlayAdminComponent
{
    /**
     * "booted" runs after mount() on the first request and after hydrate()
     * on every Livewire action, so this also covers a component the host
     * mounted on a route whose middleware Livewire does not re-run.
     */
    public function bootedInlayAdminComponent(): void
    {
        app(InlayManager::class)->authorizeAdmin($this->authorizedPage());
    }

    protected function authorizedPage(): ?Page
    {
        return null;
    }

    protected function authorizeReplacingHomepage(): void
    {
        Page::query()->homepage()->get()
            ->each(fn (Page $homepage) => app(InlayManager::class)->authorizeAdmin($homepage));
    }

    public function displayTime(?CarbonInterface $time): string
    {
        return $this->formatForEditors($time, 'D MMM YYYY, h:mm a');
    }

    public function displayDate(?CarbonInterface $time): string
    {
        return $this->formatForEditors($time, 'D MMM YYYY');
    }

    private function formatForEditors(?CarbonInterface $time, string $format): string
    {
        $timezone = config('inlay.admin.timezone') ?? config('app.timezone');

        return $time?->toImmutable()->setTimezone($timezone)->isoFormat($format) ?? '';
    }

    /**
     * @param  view-string  $view
     * @param  array<string, mixed>  $data
     */
    protected function adminView(string $view, string $title, array $data = []): View
    {
        $layout = config('inlay.admin.layout');

        $rendered = view($view, ['title' => $title, ...$data]);

        if (! is_string($layout) || $layout === '') {
            return $rendered->layout('inlay::layout', ['title' => $title]);
        }

        return $rendered->layout('inlay::host-layout', ['component' => $layout, 'title' => $title]);
    }
}
