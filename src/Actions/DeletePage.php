<?php

declare(strict_types=1);

namespace WeArePixel\Inlay\Actions;

use WeArePixel\Inlay\Events\PageDeleted;
use WeArePixel\Inlay\Models\Page;

final class DeletePage
{
    public function execute(Page $page, int|string|null $deletedBy = null): void
    {
        $page->delete();

        PageDeleted::dispatch($page, $deletedBy);
    }
}
