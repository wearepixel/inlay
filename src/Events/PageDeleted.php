<?php

declare(strict_types=1);

namespace WeArePixel\Inlay\Events;

use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;
use WeArePixel\Inlay\Models\Page;

/**
 * Leaves out SerializesModels: a queued listener would look the page up again
 * and find it gone.
 */
final class PageDeleted implements ShouldDispatchAfterCommit
{
    use Dispatchable;

    public function __construct(
        public readonly Page $page,
        public readonly int|string|null $userId = null,
    ) {}
}
