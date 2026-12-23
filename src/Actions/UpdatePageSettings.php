<?php

declare(strict_types=1);

namespace WeArePixel\Inlay\Actions;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use WeArePixel\Inlay\Events\PageSettingsUpdated;
use WeArePixel\Inlay\Models\Page;

final class UpdatePageSettings
{
    public function __construct(private readonly SetPageAsHomepage $setPageAsHomepage) {}

    public function execute(
        Page $page,
        string $title,
        ?string $path,
        ?string $metaTitle,
        ?string $metaDescription,
        bool $isHomepage,
        int|string|null $updatedBy = null,
    ): void {
        DB::transaction(function () use ($page, $title, $path, $metaTitle, $metaDescription, $isHomepage, $updatedBy) {
            $before = $page->attributesToArray();

            $page->update([
                'title' => $title,
                'path' => $path,
                'meta_title' => $metaTitle,
                'meta_description' => $metaDescription,
            ]);

            if ($isHomepage) {
                $this->setPageAsHomepage->execute($page);
            } elseif ($page->is_homepage) {
                $page->update(['is_homepage' => false]);
            }

            $previous = Arr::where(
                Arr::only($before, ['title', 'path', 'meta_title', 'meta_description', 'is_homepage']),
                fn (mixed $value, string $attribute) => $value !== $page->getAttribute($attribute),
            );

            if ($previous !== []) {
                PageSettingsUpdated::dispatch($page, $previous, $updatedBy);
            }
        });
    }
}
